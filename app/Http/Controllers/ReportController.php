<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'daily');
        $date = $request->get('date', now()->format('Y-m-d'));

        // Obtener datos según el período seleccionado
        $data = $this->getReportData($period, $date);

        // Datos para gráficos
        $chartData = $this->getChartData($period);

        // Top productos más vendidos
        $topProducts = $this->getTopProducts();

        // Estadísticas generales
        $stats = $this->getGeneralStats();

        return view('reports.index', compact('data', 'chartData', 'topProducts', 'stats', 'period', 'date'));
    }

    private function getReportData($period, $date)
    {
        $startDate = $this->getStartDate($period, $date);
        $endDate = $this->getEndDate($period, $date);

        // Ventas del período
        $sales = Sale::whereBetween('created_at', [$startDate, $endDate])
                    ->with('details.product')
                    ->get();

        // Compras del período
        $purchases = Purchase::whereBetween('created_at', [$startDate, $endDate])
                           ->with('product')
                           ->get();

        // Calcular métricas
        $totalSales = $sales->sum('total');
        $totalPurchases = $purchases->sum('total');
        $profit = $totalSales - $totalPurchases;

        // Ventas por día (para gráficos diarios)
        $dailySales = Sale::whereBetween('created_at', [$startDate, $endDate])
                         ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as total'))
                         ->groupBy('date')
                         ->orderBy('date')
                         ->get();

        return [
            'sales' => $sales,
            'purchases' => $purchases,
            'total_sales' => $totalSales,
            'total_purchases' => $totalPurchases,
            'profit' => $profit,
            'daily_sales' => $dailySales,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];
    }

    private function getChartData($period)
    {
        $days = $period === 'daily' ? 30 : ($period === 'weekly' ? 12 : 12);

        $chartData = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $sales = Sale::whereDate('created_at', $date)->sum('total');
            $purchases = Purchase::whereDate('created_at', $date)->sum('total');

            $chartData[] = [
                'date' => $date->format('d/m'),
                'sales' => $sales,
                'purchases' => $purchases,
                'profit' => $sales - $purchases,
            ];
        }

        return $chartData;
    }

    private function getTopProducts()
    {
        return SaleDetail::select('product_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
                        ->with('product')
                        ->groupBy('product_id')
                        ->orderBy('total_sold', 'desc')
                        ->limit(10)
                        ->get();
    }

    private function getGeneralStats()
    {
        $today = now()->toDateString();
        $thisMonth = now()->format('Y-m');
        $thisYear = now()->format('Y');

        return [
            'today_sales' => Sale::whereDate('created_at', $today)->sum('total'),
            'today_profit' => Sale::whereDate('created_at', $today)->sum('total') - Purchase::whereDate('created_at', $today)->sum('total'),
            'monthly_sales' => Sale::where('created_at', 'like', $thisMonth . '%')->sum('total'),
            'monthly_profit' => Sale::where('created_at', 'like', $thisMonth . '%')->sum('total') - Purchase::where('created_at', 'like', $thisMonth . '%')->sum('total'),
            'yearly_sales' => Sale::where('created_at', 'like', $thisYear . '%')->sum('total'),
            'yearly_profit' => Sale::where('created_at', 'like', $thisYear . '%')->sum('total') - Purchase::where('created_at', 'like', $thisYear . '%')->sum('total'),
        ];
    }

    private function getStartDate($period, $date)
    {
        $date = Carbon::parse($date);

        switch ($period) {
            case 'daily':
                return $date->startOfDay();
            case 'weekly':
                return $date->startOfWeek();
            case 'monthly':
                return $date->startOfMonth();
            case 'yearly':
                return $date->startOfYear();
            default:
                return $date->startOfDay();
        }
    }

    private function getEndDate($period, $date)
    {
        $date = Carbon::parse($date);

        switch ($period) {
            case 'daily':
                return $date->endOfDay();
            case 'weekly':
                return $date->endOfWeek();
            case 'monthly':
                return $date->endOfMonth();
            case 'yearly':
                return $date->endOfYear();
            default:
                return $date->endOfDay();
        }
    }

    public function products(Request $request)
    {
        $products = Product::with(['purchases', 'saleDetails'])
                          ->withCount(['purchases', 'saleDetails'])
                          ->get()
                          ->map(function ($product) {
                              $totalPurchased = $product->purchases->sum('total');
                              $totalSold = $product->saleDetails->sum('subtotal');
                              $profit = $totalSold - $totalPurchased;
                              $margin = $totalSold > 0 ? ($profit / $totalSold) * 100 : 0;

                              return [
                                  'id' => $product->id,
                                  'name' => $product->name,
                                  'code' => $product->code,
                                  'stock' => $product->stock,
                                  'total_purchased' => $totalPurchased,
                                  'total_sold' => $totalSold,
                                  'profit' => $profit,
                                  'margin' => $margin,
                                  'purchase_count' => $product->purchases_count,
                                  'sale_count' => $product->sale_details_count,
                              ];
                          })
                          ->sortByDesc('profit');

        return view('reports.products', compact('products'));
    }
}
