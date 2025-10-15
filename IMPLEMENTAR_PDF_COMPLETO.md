# 📄 GUÍA COMPLETA: REPORTES PDF PARA TODOS LOS MÓDULOS

## ✅ YA IMPLEMENTADOS:

### **1. Productos** ✅
- ✅ Método `exportPDF()` en `ProductController.php`
- ✅ Ruta `/products/pdf`
- ✅ Vista `resources/views/products/pdf.blade.php`
- ✅ Botón rojo "Exportar PDF" en la vista de productos

### **2. Ventas** ✅
- ✅ Método `exportPDF()` en `SaleController.php`
- ✅ Ruta `/sales/pdf`
- ✅ Vista `resources/views/sales/pdf.blade.php`
- ✅ Botón rojo "Exportar PDF" en la vista de ventas

### **3. Clientes** ✅
- ✅ Método `exportPDF()` en `CustomerController.php`
- ✅ Ruta `/customers/pdf`
- ✅ Vista `resources/views/customers/pdf.blade.php`
- ✅ Botón rojo "Exportar PDF" en la vista de clientes

### **4. Proveedores** ✅
- ✅ Método `exportPDF()` en `SupplierController.php`
- ✅ Ruta `/suppliers/pdf`
- ✅ Vista `resources/views/suppliers/pdf.blade.php`
- ✅ Botón rojo "Exportar PDF" en la vista de proveedores

## 📋 PENDIENTES:

### **5. Categorías** ❌
### **6. Compras** ❌
### **7. Facturas** ❌

---

## 🔧 CÓDIGO PARA IMPLEMENTAR CADA MÓDULO RESTANTE

### **CATEGORÍAS**

#### 1. CategoryController.php - Agregar método:
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPDF()
{
    $categories = Category::withCount('products')->get();
    $pdf = PDF::loadView('categories.pdf', compact('categories'));
    return $pdf->download('categorias_' . date('Y-m-d') . '.pdf');
}
```

#### 2. routes/web.php - Agregar ruta:
```php
Route::get('/categories/pdf', [CategoryController::class, 'exportPDF'])->name('categories.pdf');
```

#### 3. categories/index.blade.php - Agregar botón:
```blade
<div class="flex space-x-3">
    <a href="{{ route('categories.pdf') }}" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium flex items-center space-x-2">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        <span>Exportar PDF</span>
    </a>
    <a href="{{ route('categories.create') }}" class="px-6 py-3 bg-indigo-600...">
        Nueva Categoría
    </a>
</div>
```

#### 4. categories/pdf.blade.php - Crear vista:
```html
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Categorías</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 20px; }
        h1 { color: #4F46E5; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4F46E5; color: white; padding: 8px; }
        td { border: 1px solid #ddd; padding: 6px; }
    </style>
</head>
<body>
    <h1>REPORTE DE CATEGORÍAS</h1>
    <p>Generado: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Productos</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description ?? 'Sin descripción' }}</td>
                <td style="text-align: center;">{{ $category->products_count }}</td>
                <td style="text-align: center;">
                    <span style="padding: 2px 6px; border-radius: 3px; font-size: 8px; background-color: #dcfce7; color: #16a34a;">
                        Activa
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
```

---

### **COMPRAS**

#### 1. PurchaseController.php - Agregar método:
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPDF()
{
    $purchases = Purchase::with(['product', 'supplier', 'user'])->latest()->get();
    $pdf = PDF::loadView('purchases.pdf', compact('purchases'));
    return $pdf->download('compras_' . date('Y-m-d') . '.pdf');
}
```

#### 2. routes/web.php - Agregar ruta:
```php
Route::get('/purchases/pdf', [PurchaseController::class, 'exportPDF'])->name('purchases.pdf');
```

#### 3. purchases/index.blade.php - Agregar botón:
```blade
<div class="flex space-x-3">
    <a href="{{ route('purchases.pdf') }}" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium flex items-center space-x-2">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        <span>Exportar PDF</span>
    </a>
</div>
```

---

### **FACTURAS**

#### 1. InvoiceController.php - Agregar método:
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPDF()
{
    $invoices = Invoice::with(['sale.customer', 'sale.user'])->latest()->get();
    $pdf = PDF::loadView('invoices.pdf', compact('invoices'));
    return $pdf->download('facturas_' . date('Y-m-d') . '.pdf');
}
```

#### 2. routes/web.php - Agregar ruta:
```php
Route::get('/invoices/pdf', [InvoiceController::class, 'exportPDF'])->name('invoices.pdf');
```

#### 3. invoices/index.blade.php - Agregar botón:
```blade
<div class="flex space-x-3">
    <a href="{{ route('invoices.pdf') }}" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium flex items-center space-x-2">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        <span>Exportar PDF</span>
    </a>
</div>
```

---

## 🎨 PATRÓN ESTÁNDAR PARA TODOS LOS MÓDULOS

### **1. Controlador** - Agregar:
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPDF()
{
    $items = Modelo::with(['relaciones'])->get();
    $pdf = PDF::loadView('modulo.pdf', compact('items'));
    return $pdf->download('modulo_' . date('Y-m-d') . '.pdf');
}
```

### **2. Rutas** - Agregar:
```php
Route::get('/modulo/pdf', [ModuloController::class, 'exportPDF'])->name('modulo.pdf');
```

### **3. Vista Index** - Agregar botón:
```blade
<div class="flex space-x-3">
    <a href="{{ route('modulo.pdf') }}" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium flex items-center space-x-2">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        <span>Exportar PDF</span>
    </a>
    <a href="{{ route('modulo.create') }}" class="px-6 py-3 bg-indigo-600...">
        Nuevo
    </a>
</div>
```

### **4. Vista PDF** - Crear `modulo/pdf.blade.php`:
```html
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Modulo</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 20px; }
        h1 { color: #4F46E5; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4F46E5; color: white; padding: 8px; }
        td { border: 1px solid #ddd; padding: 6px; }
    </style>
</head>
<body>
    <h1>REPORTE DE MODULO</h1>
    <p>Generado: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Campo1</th>
                <th>Campo2</th>
                <th>Campo3</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item->campo1 }}</td>
                <td>{{ $item->campo2 }}</td>
                <td>{{ $item->campo3 }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
```

---

## ✅ CHECKLIST DE IMPLEMENTACIÓN

- [x] **Productos** - PDF implementado
- [x] **Ventas** - PDF implementado
- [x] **Clientes** - PDF implementado
- [x] **Proveedores** - PDF implementado
- [ ] **Categorías** - Pendiente
- [ ] **Compras** - Pendiente
- [ ] **Facturas** - Pendiente

---

## 🚀 PASOS PARA COMPLETAR:

1. **Categorías**: Copiar el patrón de productos
2. **Compras**: Adaptar el patrón para compras
3. **Facturas**: Adaptar el patrón para facturas

**¿Quieres que implemente los módulos restantes ahora?** 🚀
