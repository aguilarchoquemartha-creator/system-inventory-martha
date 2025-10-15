<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Productos</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 20px; }
        h1 { color: #4F46E5; text-align: center; margin-bottom: 5px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4F46E5; padding-bottom: 10px; }
        .info { margin-bottom: 15px; font-size: 9px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4F46E5; color: white; padding: 8px; text-align: left; font-size: 9px; }
        td { border: 1px solid #ddd; padding: 6px; font-size: 9px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .total { font-weight: bold; background-color: #f0f0f0; }
        .footer { margin-top: 30px; text-align: center; font-size: 8px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
        .stock-badge { padding: 2px 6px; border-radius: 3px; font-size: 8px; }
        .low-stock { background-color: #fee2e2; color: #dc2626; }
        .good-stock { background-color: #dcfce7; color: #16a34a; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE DE PRODUCTOS</h1>
        <p style="margin: 0; color: #666;">Inventario - Tienda de Barrio Martha</p>
    </div>

    <div class="info">
        <strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Total de productos:</strong> {{ $products->count() }}<br>
        <strong>Productos con stock bajo:</strong> {{ $products->where('stock', '<=', 'min_stock')->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 12%;">Código</th>
                <th style="width: 25%;">Producto</th>
                <th style="width: 15%;">Categoría</th>
                <th style="width: 8%;">Stock</th>
                <th style="width: 10%;">Comprado</th>
                <th style="width: 10%;">Vendido</th>
                <th style="width: 10%;">Precio Compra</th>
                <th style="width: 10%;">Precio Venta</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->code }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category ?? 'Sin categoría' }}</td>
                <td style="text-align: center;">
                    <span class="stock-badge {{ $product->stock <= $product->min_stock ? 'low-stock' : 'good-stock' }}">
                        {{ $product->stock }}
                    </span>
                </td>
                <td style="text-align: center;">{{ $product->purchases_count ?? 0 }}</td>
                <td style="text-align: center;">{{ $product->sale_details_count ?? 0 }}</td>
                <td style="text-align: right;">{{ currency($product->purchase_price) }}</td>
                <td style="text-align: right;">{{ currency($product->sale_price) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Documento generado automáticamente por el Sistema de Gestión</p>
        <p>© {{ date('Y') }} Tienda de Barrio Martha - Todos los derechos reservados</p>
    </div>
</body>
</html>
