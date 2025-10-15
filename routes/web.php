<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\PaymentMethodProviderController;
use App\Http\Controllers\ProviderUtilityReportController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\AuditController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Password Reset Routes
Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'store'])->name('password.email');
Route::get('/reset-password', [PasswordResetController::class, 'edit'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Products (All users)
    Route::get('/products/pdf', [ProductController::class, 'exportPDF'])->name('products.pdf');
    Route::resource('products', ProductController::class);
    
    // Sales (All users)
    Route::get('/sales/pdf', [SaleController::class, 'exportPDF'])->name('sales.pdf');
    Route::get('/sales/create/pos', [SaleController::class, 'pos'])->name('sales.pos');
    Route::resource('sales', SaleController::class);
    
    // Customers (All users)
    Route::get('/customers/pdf', [CustomerController::class, 'exportPDF'])->name('customers.pdf');
    Route::resource('customers', CustomerController::class);
    
    // Invoices (All users)
    Route::get('/invoices/pdf', [InvoiceController::class, 'exportPDF'])->name('invoices.pdf');
    Route::resource('invoices', InvoiceController::class);
    Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
    Route::post('/invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.updateStatus');
    
    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        // Purchases
        Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('/purchases/pdf', [PurchaseController::class, 'exportPDF'])->name('purchases.pdf');
        
        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/products', [ReportController::class, 'products'])->name('reports.products');
        
        // Categories
        Route::get('/categories/pdf', [CategoryController::class, 'exportPDF'])->name('categories.pdf');
        Route::resource('categories', CategoryController::class);
        
        // Suppliers
        Route::get('/suppliers/pdf', [SupplierController::class, 'exportPDF'])->name('suppliers.pdf');
        Route::resource('suppliers', SupplierController::class);
        
        // Payment Methods
        Route::resource('payment-methods', PaymentMethodController::class);
    });

    // Units
    Route::resource('units', UnitController::class);

    // Payment Method Providers
    Route::resource('payment-method-providers', PaymentMethodProviderController::class);

    // Provider Utility Reports
    Route::get('/provider-utility-reports', [ProviderUtilityReportController::class, 'index'])->name('provider-utility-reports.index');
    Route::get('/provider-utility-reports/pdf', [ProviderUtilityReportController::class, 'exportPDF'])->name('provider-utility-reports.pdf');

    // Admin only management
    Route::middleware('role:admin')->group(function () {
        // Users
        Route::resource('users', UserController::class);
        
        // Permissions
        Route::resource('permissions', PermissionController::class);
        
        // Units
        Route::resource('units', UnitController::class);
        
        // Payment Method Providers
        Route::resource('payment-method-providers', PaymentMethodProviderController::class);
        
        // Provider Utility Reports
        Route::get('/provider-utility-reports', [ProviderUtilityReportController::class, 'index'])->name('provider-utility-reports.index');
        Route::get('/provider-utility-reports/pdf', [ProviderUtilityReportController::class, 'exportPDF'])->name('provider-utility-reports.pdf');
        
        // Audit
        Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
        Route::get('/audit/{audit}', [AuditController::class, 'show'])->name('audit.show');
    });
});
