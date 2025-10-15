<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentMethodProvider;

class PaymentMethodProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PaymentMethodProvider::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        $paymentMethods = $query->where('active', true)
                              ->orderBy('name')
                              ->paginate(15);

        return view('payment_method_providers.index', compact('paymentMethods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('payment_method_providers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:payment_method_providers',
            'description' => 'nullable|string',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->has('active');

        PaymentMethodProvider::create($validated);

        return redirect()->route('payment-method-providers.index')
                        ->with('success', 'Método de pago creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PaymentMethodProvider $paymentMethodProvider)
    {
        $paymentMethodProvider->load(['purchases' => function($query) {
            $query->with(['product', 'supplier'])->latest()->take(10);
        }]);

        return view('payment_method_providers.show', compact('paymentMethodProvider'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PaymentMethodProvider $paymentMethodProvider)
    {
        return view('payment_method_providers.edit', compact('paymentMethodProvider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PaymentMethodProvider $paymentMethodProvider)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:payment_method_providers,name,' . $paymentMethodProvider->id,
            'description' => 'nullable|string',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->has('active');

        $paymentMethodProvider->update($validated);

        return redirect()->route('payment-method-providers.index')
                        ->with('success', 'Método de pago actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PaymentMethodProvider $paymentMethodProvider)
    {
        if ($paymentMethodProvider->purchases()->count() > 0) {
            return redirect()->route('payment-method-providers.index')
                ->with('error', 'No se puede eliminar un método de pago que tiene compras asociadas.');
        }

        $paymentMethodProvider->delete();

        return redirect()->route('payment-method-providers.index')
                        ->with('success', 'Método de pago eliminado exitosamente.');
    }
}
