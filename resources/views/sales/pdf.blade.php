<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Ventas</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 20px; }
        h1 { color: #4F46E5; text-align: center; margin-bottom: 5px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4F46E5; padding-bottom: 10px; }
        .info { margin-bottom: 15px; font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4F46E5; color: white; padding: 8px; text-align: left; font-size: 10px; }
        td { border: 1px solid #ddd; padding: 6px; font-size: 10px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .total { font-weight: bold; background-color: #f0f0f0; }
        .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE DE VENTAS</h1>
        <p style="margin: 0; color: #666;">Tienda de Barrio Martha</p>
    </div>

    <div class="info">
        <strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Total de ventas:</strong> {{ $sales->count() }}<br>
        <strong>Monto total:</strong> {{ currency($sales->sum('total')) }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 8%;">ID</th>
                <th style="width: 15%;">Fecha</th>
                <th style="width: 25%;">Cliente</th>
                <th style="width: 20%;">Método Pago</th>
                <th style="width: 12%;">Total</th>
                <th style="width: 10%;">Estado</th>
                <th style="width: 10%;">Vendedor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td>#{{ $sale->id }}</td>
                <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $sale->customer->name ?? 'Cliente General' }}</td>
                <td>{{ $sale->payments->first()?->paymentMethod->name ?? 'N/A' }}</td>
                <td style="text-align: right;">{{ currency($sale->total) }}</td>
                <td>
                    @if($sale->status === 'completed') Completada
                    @elseif($sale->status === 'pending') Pendiente
                    @else Cancelada
                    @endif
                </td>
                <td>{{ $sale->user->name }}</td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="4" style="text-align: right;"><strong>TOTAL:</strong></td>
                <td style="text-align: right;"><strong>{{ currency($sales->sum('total')) }}</strong></td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Documento generado automáticamente por el Sistema de Gestión</p>
        <p>© {{ date('Y') }} Tienda de Barrio Martha - Todos los derechos reservados</p>
    </div>
</body>
</html>
