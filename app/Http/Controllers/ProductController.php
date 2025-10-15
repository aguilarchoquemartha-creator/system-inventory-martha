<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Búsqueda
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Filtro por stock bajo
        if ($request->has('low_stock')) {
            $query->whereColumn('stock', '<=', 'min_stock');
        }

        // Cargar conteos de compras y ventas
        $products = $query->where('active', true)
                         ->withCount([
                             'purchases as total_purchased' => function($q) {
                                 $q->select(\DB::raw('COALESCE(SUM(quantity), 0)'));
                             },
                             'purchases as purchase_count' => function($q) {
                                 $q->select(\DB::raw('COUNT(*)'));
                             },
                             'saleDetails as total_sold' => function($q) {
                                 $q->select(\DB::raw('COALESCE(SUM(quantity), 0)'));
                             },
                             'saleDetails as sale_count' => function($q) {
                                 $q->select(\DB::raw('COUNT(*)'));
                             }
                         ])
                         ->with(['purchases' => function($q) {
                             $q->latest()->take(1)->with('supplier');
                         }])
                         ->orderBy('name')
                         ->paginate(15);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:products,code',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'sale_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
                        ->with('success', 'Producto creado exitosamente');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:products,code,' . $product->id,
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'sale_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
                        ->with('success', 'Producto actualizado exitosamente');
    }

    public function destroy(Product $product)
    {
        $product->update(['active' => false]);

        return redirect()->route('products.index')
                        ->with('success', 'Producto eliminado exitosamente');
    }

    public function exportPDF()
    {
        $products = Product::with(['category', 'purchases.supplier', 'saleDetails'])
                          ->withCount(['purchases', 'saleDetails'])
                          ->get();

        $pdf = PDF::loadView('products.pdf', compact('products'));
        return $pdf->download('productos_' . date('Y-m-d') . '.pdf');
    }
}
