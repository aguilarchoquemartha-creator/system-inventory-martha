<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Utilidades por Proveedor</title>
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
        .supplier-section { margin-bottom: 20px; }
        .supplier-header { background-color: #e0e7ff; padding: 8px; margin-bottom: 10px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE DE UTILIDADES POR PROVEEDOR</h1>
        <p style="margin: 0; color: #666;">Análisis de Ganancias por Proveedor - Tienda de Barrio Martha</p>
    </div>

    <div class="info">
        <strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Período:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}<br>
        <strong>Total de proveedores:</strong> {{ $supplierSummary->count() }}<br>
        <strong>Utilidad total del período:</strong> {{ currency($supplierSummary->sum('total_profit')) }}
    </div>

    @foreach($supplierSummary as $supplierData)
        <div class="supplier-section">
            <div class="supplier-header">
                <h3 style="margin: 0; color: #3730a3; font-size: 11px;">
                    {{ $supplierData['supplier']->name }}
                    @if($supplierData['supplier']->contact_name)
                        - {{ $supplierData['supplier']->contact_name }}
                    @endif
                </h3>
            </div>

            <!-- Supplier Summary -->
            <div style="margin-bottom: 10px; padding: 8px; background-color: #f8fafc; border-radius: 4px;">
                <strong>Resumen:</strong>
                {{ $supplierData['total_purchases'] }} compras |
                Costo: {{ currency($supplierData['total_cost']) }} |
                Ingresos: {{ currency($supplierData['total_revenue']) }} |
                Utilidad: {{ currency($supplierData['total_profit']) }} |
                Margen promedio: {{ number_format($supplierData['avg_margin'], 1) }}%
            </div>

            <!-- Purchases Table -->
            <table>
                <thead>
                    <tr>
                        <th style="width: 15%;">Fecha</th>
                        <th style="width: 25%;">Producto</th>
                        <th style="width: 10%;">Cantidad</th>
                        <th style="width: 12%;">Costo Unit.</th>
                        <th style="width: 12%;">Precio Unit.</th>
                        <th style="width: 10%;">Margen</th>
                        <th style="width: 16%;">Utilidad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supplierData['purchases'] as $purchase)
                        <tr>
                            <td>{{ $purchase->created_at->format('d/m/Y') }}</td>
                            <td>{{ $purchase->product->name }}</td>
                            <td style="text-align: center;">{{ $purchase->quantity }}</td>
                            <td style="text-align: right;">{{ currency($purchase->unit_cost) }}</td>
                            <td style="text-align: right;">{{ currency($purchase->unit_price) }}</td>
                            <td style="text-align: center;">{{ $purchase->profit_margin }}%</td>
                            <td style="text-align: right; font-weight: bold;">{{ currency($purchase->total_profit) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    @if($supplierSummary->isEmpty())
        <div style="text-align: center; padding: 40px; color: #666;">
            <p>No hay datos de utilidades para el período seleccionado.</p>
        </div>
    @endif

    <div class="footer">
        <p>Documento generado automáticamente por el Sistema de Gestión</p>
        <p>© {{ date('Y') }} Tienda de Barrio Martha - Todos los derechos reservados</p>
    </div>
</body>
</html>
