<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('document', 'like', "%{$search}%");
            });
        }
        
        $customers = $query->where('active', true)
                          ->orderBy('name')
                          ->paginate(15);
        
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'document' => 'nullable|string|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);
        
        $validated['credit_limit'] = $validated['credit_limit'] ?? 0;
        $validated['current_debt'] = 0;
        
        Customer::create($validated);
        
        return redirect()->route('customers.index')
                        ->with('success', 'Cliente creado exitosamente');
    }

    public function show(Customer $customer)
    {
        // Cargar ventas recientes
        $customer->load(['sales' => function($query) {
            $query->with('payments.paymentMethod')->latest()->take(10);
        }]);
        
        // Obtener productos más comprados por este cliente
        $topProducts = \DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->where('sales.customer_id', $customer->id)
            ->select(
                'products.id',
                'products.name',
                'products.code',
                \DB::raw('SUM(sale_details.quantity) as total_quantity'),
                \DB::raw('COUNT(DISTINCT sales.id) as times_purchased'),
                \DB::raw('SUM(sale_details.subtotal) as total_spent')
            )
            ->groupBy('products.id', 'products.name', 'products.code')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();
        
        // Estadísticas generales
        $stats = [
            'total_sales' => $customer->sales()->count(),
            'total_spent' => $customer->sales()->sum('total'),
            'average_purchase' => $customer->sales()->avg('total'),
        ];
        
        return view('customers.show', compact('customer', 'topProducts', 'stats'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'document' => 'nullable|string|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);
        
        $customer->update($validated);
        
        return redirect()->route('customers.index')
                        ->with('success', 'Cliente actualizado exitosamente');
    }

    public function destroy(Customer $customer)
    {
        $customer->update(['active' => false]);
        
        return redirect()->route('customers.index')
                        ->with('success', 'Cliente eliminado exitosamente');
    }

    public function exportPDF()
    {
        $customers = Customer::where('active', true)
                           ->with(['sales' => function($query) {
                               $query->select('customer_id', \DB::raw('SUM(total) as total_spent'), \DB::raw('COUNT(*) as purchase_count'));
                           }])
                           ->get();

        $pdf = PDF::loadView('customers.pdf', compact('customers'));
        return $pdf->download('clientes_' . date('Y-m-d') . '.pdf');
    }
}
