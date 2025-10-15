<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['sale', 'customer']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $invoices = $query->latest()->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    public function create(Request $request)
    {
        $saleId = $request->get('sale_id');
        $sale = null;

        if ($saleId) {
            $sale = Sale::with(['customer', 'details.product'])->findOrFail($saleId);
            
            // Verificar si ya tiene factura
            if ($sale->invoice) {
                return redirect()->route('invoices.show', $sale->invoice)
                    ->with('info', 'Esta venta ya tiene una factura generada.');
            }
        }

        return view('invoices.create', compact('sale'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'business_name' => 'required|string|max:255',
            'business_tax_id' => 'nullable|string|max:50',
            'business_address' => 'nullable|string',
            'business_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ]);

        $sale = Sale::with(['customer', 'details'])->findOrFail($validated['sale_id']);

        // Verificar si ya tiene factura
        if ($sale->invoice) {
            return redirect()->route('invoices.show', $sale->invoice)
                ->with('info', 'Esta venta ya tiene una factura generada.');
        }

        $invoiceData = [
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'sale_id' => $sale->id,
            'customer_id' => $sale->customer_id,
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'] ?? null,
            'subtotal' => $sale->subtotal,
            'tax' => $sale->tax,
            'discount' => $sale->discount,
            'total' => $sale->total,
            'business_name' => $validated['business_name'],
            'business_tax_id' => $validated['business_tax_id'] ?? null,
            'business_address' => $validated['business_address'] ?? null,
            'business_phone' => $validated['business_phone'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ];

        // Snapshot de datos del cliente
        if ($sale->customer) {
            $invoiceData['customer_name'] = $sale->customer->name;
            $invoiceData['customer_tax_id'] = $sale->customer->document;
            $invoiceData['customer_address'] = $sale->customer->address;
            $invoiceData['customer_phone'] = $sale->customer->phone;
            $invoiceData['customer_email'] = $sale->customer->email;
        }

        $invoice = Invoice::create($invoiceData);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Factura generada exitosamente.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['sale.details.product', 'customer']);
        return view('invoices.show', compact('invoice'));
    }

    public function print(Invoice $invoice)
    {
        $invoice->load(['sale.details.product', 'customer']);
        return view('invoices.print', compact('invoice'));
    }

    public function updateStatus(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,cancelled',
        ]);

        $invoice->update(['status' => $validated['status']]);

        return redirect()->back()
            ->with('success', 'Estado de factura actualizado.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Factura eliminada exitosamente.');
    }

    public function exportPDF()
    {
        $invoices = Invoice::with(['sale.customer', 'sale.user'])->latest()->get();
        $pdf = PDF::loadView('invoices.pdf', compact('invoices'));
        return $pdf->download('facturas_' . date('Y-m-d') . '.pdf');
    }
}
