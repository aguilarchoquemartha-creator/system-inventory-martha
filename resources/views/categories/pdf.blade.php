<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Categorías</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE DE CATEGORÍAS</h1>
        <p style="margin: 0; color: #666;">Inventario - Tienda de Barrio Martha</p>
    </div>

    <div class="info">
        <strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Total de categorías:</strong> {{ $categories->count() }}<br>
        <strong>Productos totales:</strong> {{ $categories->sum('products_count') }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30%;">Nombre</th>
                <th style="width: 45%;">Descripción</th>
                <th style="width: 15%;">Productos</th>
                <th style="width: 10%;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description ?? 'Sin descripción' }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $category->products_count }}</td>
                <td style="text-align: center;">
                    <span style="padding: 2px 6px; border-radius: 3px; font-size: 8px; background-color: #dcfce7; color: #16a34a;">
                        Activa
                    </span>
                </td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="2" style="text-align: right;"><strong>TOTAL:</strong></td>
                <td style="text-align: center; font-weight: bold;">{{ $categories->sum('products_count') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Documento generado automáticamente por el Sistema de Gestión</p>
        <p>© {{ date('Y') }} Tienda de Barrio Martha - Todos los derechos reservados</p>
    </div>
</body>
</html>
