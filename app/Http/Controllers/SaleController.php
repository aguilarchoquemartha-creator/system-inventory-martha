<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['user', 'customer', 'payments.paymentMethod']);
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('id', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $sales = $query->latest()->paginate(15);
        
        return view('sales.index', compact('sales'));
    }

    public function pos()
    {
        $products = Product::where('active', true)
                          ->where('stock', '>', 0)
                          ->orderBy('name')
                          ->get();
        
        $customers = Customer::where('active', true)
                            ->orderBy('name')
                            ->get();
        
        return view('sales.pos', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        
        try {
            $subtotal = 0;
            $saleDetails = [];
            
            // Calcular subtotal y preparar detalles
            foreach ($validated['products'] as $item) {
                $product = Product::findOrFail($item['id']);
                
                // Verificar stock
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock insuficiente para {$product->name}");
                }
                
                $itemSubtotal = $product->sale_price * $item['quantity'];
                $subtotal += $itemSubtotal;
                
                $saleDetails[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->sale_price,
                    'subtotal' => $itemSubtotal,
                ];
                
                // Actualizar stock
                $product->decrement('stock', $item['quantity']);
            }
            
            $discount = $validated['discount'] ?? 0;
            $total = $subtotal - $discount;
            
            // Crear venta
            $sale = Sale::create([
                'user_id' => auth()->id(),
                'customer_id' => $validated['customer_id'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => 0,
                'total' => $total,
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
            ]);
            
            // Crear detalles de venta
            foreach ($saleDetails as $detail) {
                $sale->details()->create($detail);
            }
            
            // Registrar el pago
            Payment::create([
                'sale_id' => $sale->id,
                'payment_method_id' => $validated['payment_method_id'],
                'amount' => $total,
                'payment_date' => now(),
                'status' => 'completed',
            ]);
            
            DB::commit();
            
            return redirect()->route('sales.show', $sale)
                           ->with('success', 'Venta registrada exitosamente');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function exportPDF()
    {
        $sales = Sale::with(['customer', 'user', 'payments.paymentMethod'])->latest()->get();
        $pdf = PDF::loadView('sales.pdf', compact('sales'));
        return $pdf->download('ventas_' . date('Y-m-d') . '.pdf');
    }

    public function show(Sale $sale)
    {
        $sale->load(['details.product', 'customer', 'user']);
        return view('sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        if ($sale->status === 'cancelled') {
            return back()->with('error', 'Esta venta ya está cancelada');
        }
        
        DB::beginTransaction();
        
        try {
            // Devolver stock
            foreach ($sale->details as $detail) {
                $detail->product->increment('stock', $detail->quantity);
            }
            
            // Si era crédito, reducir deuda
            if ($sale->payment_method === 'credit' && $sale->customer_id) {
                $sale->customer->decrement('current_debt', $sale->total);
            }
            
            $sale->update(['status' => 'cancelled']);
            
            DB::commit();
            
            return redirect()->route('sales.index')
                           ->with('success', 'Venta cancelada exitosamente');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
