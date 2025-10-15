<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Facturas</title>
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
        .status-badge { padding: 2px 6px; border-radius: 3px; font-size: 8px; }
        .pending { background-color: #fef3c7; color: #d97706; }
        .paid { background-color: #dcfce7; color: #16a34a; }
        .cancelled { background-color: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE DE FACTURAS</h1>
        <p style="margin: 0; color: #666;">Sistema de Facturación - Tienda de Barrio Martha</p>
    </div>

    <div class="info">
        <strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Total de facturas:</strong> {{ $invoices->count() }}<br>
        <strong>Valor total:</strong> {{ currency($invoices->sum('total')) }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 12%;">Número</th>
                <th style="width: 10%;">Fecha</th>
                <th style="width: 20%;">Cliente</th>
                <th style="width: 10%;">Subtotal</th>
                <th style="width: 8%;">IVA</th>
                <th style="width: 8%;">Desc.</th>
                <th style="width: 12%;">Total</th>
                <th style="width: 10%;">Estado</th>
                <th style="width: 10%;">Vencimiento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
            <tr>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                <td>{{ $invoice->customer_name ?? 'Cliente General' }}</td>
                <td style="text-align: right;">{{ currency($invoice->subtotal) }}</td>
                <td style="text-align: right;">{{ currency($invoice->tax) }}</td>
                <td style="text-align: right;">{{ currency($invoice->discount) }}</td>
                <td style="text-align: right; font-weight: bold;">{{ currency($invoice->total) }}</td>
                <td style="text-align: center;">
                    <span class="status-badge {{ $invoice->status === 'pending' ? 'pending' : ($invoice->status === 'paid' ? 'paid' : 'cancelled') }}">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </td>
                <td>{{ $invoice->due_date ? $invoice->due_date->format('d/m/Y') : 'N/A' }}</td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="3" style="text-align: right;"><strong>TOTALES:</strong></td>
                <td style="text-align: right; font-weight: bold;">{{ currency($invoices->sum('subtotal')) }}</td>
                <td style="text-align: right; font-weight: bold;">{{ currency($invoices->sum('tax')) }}</td>
                <td style="text-align: right; font-weight: bold;">{{ currency($invoices->sum('discount')) }}</td>
                <td style="text-align: right; font-weight: bold;">{{ currency($invoices->sum('total')) }}</td>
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
