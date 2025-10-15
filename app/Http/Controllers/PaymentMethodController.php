<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $paymentMethods = PaymentMethod::orderBy('sort_order')->get();
        return view('payment-methods.index', compact('paymentMethods'));
    }

    public function create()
    {
        return view('payment-methods.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,card,transfer,qr,other',
            'description' => 'nullable|string',
            'account_number' => 'nullable|string|max:100',
            'account_holder' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'qr_code' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'instructions' => 'nullable|string',
            'active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['active'] = $request->has('active');

        // Handle QR code upload
        if ($request->hasFile('qr_code')) {
            $path = $request->file('qr_code')->store('qr-codes', 'public');
            $validated['qr_code_path'] = $path;
        }

        PaymentMethod::create($validated);

        return redirect()->route('payment-methods.index')
            ->with('success', 'Método de pago creado exitosamente.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('payment-methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,card,transfer,qr,other',
            'description' => 'nullable|string',
            'account_number' => 'nullable|string|max:100',
            'account_holder' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'qr_code' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'instructions' => 'nullable|string',
            'active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['active'] = $request->has('active');

        // Handle QR code upload
        if ($request->hasFile('qr_code')) {
            // Delete old QR code
            if ($paymentMethod->qr_code_path) {
                Storage::disk('public')->delete($paymentMethod->qr_code_path);
            }
            $path = $request->file('qr_code')->store('qr-codes', 'public');
            $validated['qr_code_path'] = $path;
        }

        $paymentMethod->update($validated);

        return redirect()->route('payment-methods.index')
            ->with('success', 'Método de pago actualizado exitosamente.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        if ($paymentMethod->payments()->count() > 0) {
            return redirect()->route('payment-methods.index')
                ->with('error', 'No se puede eliminar un método de pago con transacciones asociadas.');
        }

        // Delete QR code if exists
        if ($paymentMethod->qr_code_path) {
            Storage::disk('public')->delete($paymentMethod->qr_code_path);
        }

        $paymentMethod->delete();

        return redirect()->route('payment-methods.index')
            ->with('success', 'Método de pago eliminado exitosamente.');
    }
}
