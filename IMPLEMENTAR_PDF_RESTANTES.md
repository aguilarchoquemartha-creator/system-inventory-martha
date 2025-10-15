# 📄 IMPLEMENTAR PDF PARA MÓDULOS RESTANTES

## ✅ YA IMPLEMENTADO:
- **Ventas** - Botón y PDF funcionando

## 📋 PENDIENTES:
- Productos
- Clientes  
- Proveedores
- Categorías
- Compras

---

## 🔧 CÓDIGO PARA CADA MÓDULO

### **1. PRODUCTOS**

#### ProductController.php - Agregar método:
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPDF()
{
    $products = Product::with('category')->get();
    $pdf = PDF::loadView('products.pdf', compact('products'));
    return $pdf->download('productos_' . date('Y-m-d') . '.pdf');
}
```

#### routes/web.php - Agregar ruta:
```php
Route::get('/products/pdf', [ProductController::class, 'exportPDF'])->name('products.pdf');
```

#### products/index.blade.php - Agregar botón (después del título):
```blade
<div class="flex space-x-3">
    <a href="{{ route('products.pdf') }}" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium flex items-center space-x-2">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        <span>Exportar PDF</span>
    </a>
    <a href="{{ route('products.create') }}" class="px-6 py-3 bg-indigo-600...">
        Nuevo Producto
    </a>
</div>
```

#### products/pdf.blade.php - Crear vista:
```html
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Productos</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 20px; }
        h1 { color: #4F46E5; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4F46E5; color: white; padding: 8px; text-align: left; }
        td { border: 1px solid #ddd; padding: 6px; }
    </style>
</head>
<body>
    <h1>REPORTE DE PRODUCTOS</h1>
    <p>Generado: {{ now()->format('d/m/Y H:i') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio Compra</th>
                <th>Precio Venta</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->code }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name ?? 'Sin categoría' }}</td>
                <td>{{ currency($product->purchase_price) }}</td>
                <td>{{ currency($product->sale_price) }}</td>
                <td>{{ $product->stock }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
```

---

### **2. CLIENTES**

#### CustomerController.php:
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPDF()
{
    $customers = Customer::all();
    $pdf = PDF::loadView('customers.pdf', compact('customers'));
    return $pdf->download('clientes_' . date('Y-m-d') . '.pdf');
}
```

#### routes/web.php:
```php
Route::get('/customers/pdf', [CustomerController::class, 'exportPDF'])->name('customers.pdf');
```

#### customers/pdf.blade.php:
```html
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Clientes</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 20px; }
        h1 { color: #4F46E5; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4F46E5; color: white; padding: 8px; }
        td { border: 1px solid #ddd; padding: 6px; }
    </style>
</head>
<body>
    <h1>REPORTE DE CLIENTES</h1>
    <p>Generado: {{ now()->format('d/m/Y H:i') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Deuda Actual</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->document }}</td>
                <td>{{ $customer->phone }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ currency($customer->current_debt) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
```

---

### **3. PROVEEDORES**

#### SupplierController.php:
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPDF()
{
    $suppliers = Supplier::withCount('purchases')->get();
    $pdf = PDF::loadView('suppliers.pdf', compact('suppliers'));
    return $pdf->download('proveedores_' . date('Y-m-d') . '.pdf');
}
```

#### routes/web.php:
```php
Route::get('/suppliers/pdf', [SupplierController::class, 'exportPDF'])->name('suppliers.pdf');
```

---

### **4. CATEGORÍAS**

#### CategoryController.php:
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPDF()
{
    $categories = Category::withCount('products')->get();
    $pdf = PDF::loadView('categories.pdf', compact('categories'));
    return $pdf->download('categorias_' . date('Y-m-d') . '.pdf');
}
```

#### routes/web.php:
```php
Route::get('/categories/pdf', [CategoryController::class, 'exportPDF'])->name('categories.pdf');
```

---

### **5. COMPRAS**

#### PurchaseController.php:
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPDF()
{
    $purchases = Purchase::with(['product', 'supplier', 'user'])->latest()->get();
    $pdf = PDF::loadView('purchases.pdf', compact('purchases'));
    return $pdf->download('compras_' . date('Y-m-d') . '.pdf');
}
```

#### routes/web.php:
```php
Route::get('/purchases/pdf', [PurchaseController::class, 'exportPDF'])->name('purchases.pdf');
```

---

## 🎨 BOTÓN ESTÁNDAR PARA TODAS LAS VISTAS

```blade
<a href="{{ route('MODULO.pdf') }}" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium flex items-center space-x-2">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
    </svg>
    <span>Exportar PDF</span>
</a>
```

---

## ✅ CHECKLIST

- [x] Ventas - PDF implementado
- [ ] Productos - Agregar método, ruta, vista PDF y botón
- [ ] Clientes - Agregar método, ruta, vista PDF y botón
- [ ] Proveedores - Agregar método, ruta, vista PDF y botón
- [ ] Categorías - Agregar método, ruta, vista PDF y botón
- [ ] Compras - Agregar método, ruta, vista PDF y botón

---

## 🚀 PASOS PARA IMPLEMENTAR CADA MÓDULO:

1. Agregar `use Barryvdh\DomPDF\Facade\Pdf;` al controlador
2. Agregar método `exportPDF()` al controlador
3. Agregar ruta en `routes/web.php`
4. Crear vista `modulo/pdf.blade.php`
5. Agregar botón en `modulo/index.blade.php`

---

**¿Quieres que implemente todos los módulos restantes ahora?** 🚀
