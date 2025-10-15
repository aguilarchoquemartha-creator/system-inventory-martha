<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Proveedores</title>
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
        <h1>REPORTE DE PROVEEDORES</h1>
        <p style="margin: 0; color: #666;">Base de Datos - Tienda de Barrio Martha</p>
    </div>

    <div class="info">
        <strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Total de proveedores:</strong> {{ $suppliers->count() }}<br>
        <strong>Proveedores activos:</strong> {{ $suppliers->where('active', true)->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30%;">Nombre</th>
                <th style="width: 20%;">Teléfono</th>
                <th style="width: 25%;">Email</th>
                <th style="width: 15%;">Compras</th>
                <th style="width: 10%;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suppliers as $supplier)
            <tr>
                <td>{{ $supplier->name }}</td>
                <td>{{ $supplier->phone ?? 'N/A' }}</td>
                <td>{{ $supplier->email ?? 'N/A' }}</td>
                <td style="text-align: center;">
                    @php
                        $purchaseCount = $supplier->purchases->first()->purchase_count ?? 0;
                        $totalPurchased = $supplier->purchases->first()->total_purchased ?? 0;
                    @endphp
                    <div>{{ $purchaseCount }} compras</div>
                    <div style="font-size: 8px; color: #666;">{{ currency($totalPurchased) }}</div>
                </td>
                <td style="text-align: center;">
                    <span style="padding: 2px 6px; border-radius: 3px; font-size: 8px; background-color: {{ $supplier->active ? '#dcfce7' : '#fee2e2' }}; color: {{ $supplier->active ? '#16a34a' : '#dc2626' }};">
                        {{ $supplier->active ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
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
