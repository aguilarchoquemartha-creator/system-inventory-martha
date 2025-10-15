<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\PaymentMethodProvider;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with(['product', 'user', 'supplier', 'paymentMethodProvider']);
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('supplier', 'like', "%{$search}%")
                  ->orWhereHas('product', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        $purchases = $query->latest()->paginate(15);
        $products = Product::where('active', true)->orderBy('name')->get();
        $paymentMethods = PaymentMethodProvider::where('active', true)->orderBy('name')->get();
        
        return view('purchases.index', compact('purchases', 'products', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'profit_margin' => 'nullable|numeric|min:0|max:100',
            'supplier' => 'nullable|string|max:255',
            'payment_method_provider_id' => 'nullable|exists:payment_method_providers,id',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        
        try {
            $product = Product::findOrFail($validated['product_id']);
            
            // Crear la compra
            $purchaseData = [
                'user_id' => auth()->id(),
                'product_id' => $validated['product_id'],
                'quantity' => $validated['quantity'],
                'unit_price' => $validated['unit_price'],
                'total' => $validated['quantity'] * $validated['unit_price'],
                'supplier' => $validated['supplier'] ?? null,
                'payment_method_provider_id' => $validated['payment_method_provider_id'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ];

            // Calcular utilidades si se proporcionan costo y margen
            if (isset($validated['unit_cost']) && isset($validated['profit_margin'])) {
                $purchaseData['unit_cost'] = $validated['unit_cost'];
                $purchaseData['profit_margin'] = $validated['profit_margin'];
                $purchaseData['total_profit'] = ($validated['unit_price'] - $validated['unit_cost']) * $validated['quantity'];
            }

            $purchase = Purchase::create($purchaseData);
            
            // Actualizar stock del producto
            $product->increment('stock', $validated['quantity']);
            
            // Actualizar precio de compra si es diferente
            if ($product->purchase_price != $validated['unit_price']) {
                $product->update(['purchase_price' => $validated['unit_price']]);
            }
            
            DB::commit();
            
            return redirect()->route('purchases.index')
                           ->with('success', 'Compra registrada exitosamente. Stock actualizado.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function exportPDF()
    {
        $purchases = Purchase::with(['product', 'user', 'supplier', 'paymentMethodProvider'])->latest()->get();
        $pdf = PDF::loadView('purchases.pdf', compact('purchases'));
        return $pdf->download('compras_' . date('Y-m-d') . '.pdf');
    }
}
