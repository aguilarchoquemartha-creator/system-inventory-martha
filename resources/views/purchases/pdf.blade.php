<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Compras</title>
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
        <h1>REPORTE DE COMPRAS</h1>
        <p style="margin: 0; color: #666;">Historial de Compras - Tienda de Barrio Martha</p>
    </div>

    <div class="info">
        <strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Total de compras:</strong> {{ $purchases->count() }}<br>
        <strong>Valor total:</strong> {{ currency($purchases->sum('total')) }}<br>
        <strong>Costo total:</strong> {{ currency($purchases->sum('unit_cost') * $purchases->sum('quantity')) }}<br>
        <strong>Utilidad total:</strong> {{ currency($purchases->sum('total_profit')) }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 12%;">Fecha</th>
                <th style="width: 20%;">Producto</th>
                <th style="width: 15%;">Proveedor</th>
                <th style="width: 10%;">Cantidad</th>
                <th style="width: 12%;">Precio Unit.</th>
                <th style="width: 10%;">Costo Unit.</th>
                <th style="width: 8%;">Margen</th>
                <th style="width: 10%;">Utilidad</th>
                <th style="width: 12%;">Total</th>
                <th style="width: 19%;">Usuario</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchases as $purchase)
            <tr>
                <td>{{ $purchase->created_at->format('d/m/Y') }}</td>
                <td>{{ $purchase->product->name }}</td>
                <td>{{ $purchase->supplier ?? 'N/A' }}</td>
                <td style="text-align: center;">{{ $purchase->quantity }}</td>
                <td style="text-align: right;">{{ currency($purchase->unit_price) }}</td>
                <td style="text-align: right;">{{ currency($purchase->unit_cost ?? 0) }}</td>
                <td style="text-align: center;">{{ $purchase->profit_margin ?? 0 }}%</td>
                <td style="text-align: right;">{{ currency($purchase->total_profit ?? 0) }}</td>
                <td style="text-align: right; font-weight: bold;">{{ currency($purchase->total) }}</td>
                <td>{{ $purchase->user->name }}</td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="3" style="text-align: right;"><strong>TOTAL:</strong></td>
                <td style="text-align: center; font-weight: bold;">{{ $purchases->sum('quantity') }}</td>
                <td></td>
                <td style="text-align: right; font-weight: bold;">{{ currency($purchases->sum('unit_cost') ?? 0) }}</td>
                <td style="text-align: center; font-weight: bold;">{{ round($purchases->avg('profit_margin'), 1) ?? 0 }}%</td>
                <td style="text-align: right; font-weight: bold;">{{ currency($purchases->sum('total_profit') ?? 0) }}</td>
                <td style="text-align: right; font-weight: bold;">{{ currency($purchases->sum('total')) }}</td>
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
