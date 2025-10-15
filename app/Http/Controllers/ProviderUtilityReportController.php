<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ProviderUtilityReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('contact_name', 'like', "%{$search}%");
        }

        $suppliers = $query->where('active', true)
                          ->with(['purchases' => function($q) {
                              $q->whereNotNull('unit_cost')
                                ->whereNotNull('total_profit');
                          }])
                          ->get();

        return view('provider_utility_reports.index', compact('suppliers'));
    }

    /**
     * Generate PDF report for provider utilities
     */
    public function exportPDF(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $supplierId = $request->get('supplier_id');

        $query = Purchase::with(['supplier', 'product', 'paymentMethodProvider'])
                         ->whereNotNull('unit_cost')
                         ->whereNotNull('total_profit')
                         ->whereBetween('created_at', [$startDate, $endDate]);

        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }

        $purchases = $query->get();

        // Group by supplier for summary
        $supplierSummary = $purchases->groupBy('supplier_id')->map(function ($supplierPurchases) {
            return [
                'supplier' => $supplierPurchases->first()->supplier,
                'total_purchases' => $supplierPurchases->count(),
                'total_cost' => $supplierPurchases->sum('unit_cost') * $supplierPurchases->sum('quantity'),
                'total_revenue' => $supplierPurchases->sum('total'),
                'total_profit' => $supplierPurchases->sum('total_profit'),
                'avg_margin' => $supplierPurchases->avg('profit_margin'),
                'purchases' => $supplierPurchases
            ];
        })->sortByDesc('total_profit');

        $pdf = PDF::loadView('provider_utility_reports.pdf', compact('supplierSummary', 'startDate', 'endDate'));
        return $pdf->download('utilidades_proveedores_' . date('Y-m-d') . '.pdf');
    }
}
