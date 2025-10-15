<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Estadísticas
        $todaySales = Sale::whereDate('created_at', Carbon::today())
            ->where('status', 'completed')
            ->sum('total');
        
        $todaySalesCount = Sale::whereDate('created_at', Carbon::today())
            ->where('status', 'completed')
            ->count();
        
        $totalProducts = Product::where('active', true)->count();
        $totalCustomers = Customer::where('active', true)->count();
        $lowStockProducts = Product::where('active', true)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();
        
        // Últimas ventas
        $recentSales = Sale::with(['user', 'customer'])
            ->where('status', 'completed')
            ->latest()
            ->take(5)
            ->get();
        
        // Productos con stock bajo
        $lowStockItems = Product::where('active', true)
            ->whereColumn('stock', '<=', 'min_stock')
            ->take(10)
            ->get();
        
        return view('dashboard', compact(
            'user',
            'todaySales',
            'todaySalesCount',
            'totalProducts',
            'totalCustomers',
            'lowStockProducts',
            'recentSales',
            'lowStockItems'
        ));
    }
}
