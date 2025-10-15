<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura {{ $invoice->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; line-height: 1.6; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .header h1 { font-size: 24px; color: #333; margin-bottom: 5px; }
        .header p { color: #666; margin: 2px 0; }
        .invoice-info { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .invoice-info div { flex: 1; }
        .invoice-info h3 { font-size: 14px; color: #333; margin-bottom: 10px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .invoice-info p { margin: 3px 0; color: #555; }
        .invoice-number { text-align: right; }
        .invoice-number h2 { font-size: 20px; color: #4F46E5; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background-color: #f3f4f6; padding: 10px; text-align: left; font-weight: bold; border-bottom: 2px solid #333; }
        td { padding: 8px 10px; border-bottom: 1px solid #ddd; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals { margin-top: 20px; float: right; width: 300px; }
        .totals table { margin: 0; }
        .totals td { padding: 5px 10px; }
        .total-row { font-size: 16px; font-weight: bold; background-color: #f3f4f6; }
        .notes { clear: both; margin-top: 40px; padding: 15px; background-color: #f9fafb; border-left: 3px solid #4F46E5; }
        .footer { margin-top: 50px; text-align: center; color: #666; font-size: 10px; border-top: 1px solid #ddd; padding-top: 20px; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <!-- Print Button -->
    <div class="no-print" style="text-align: right; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background-color: #4F46E5; color: white; border: none; border-radius: 5px; cursor: pointer;">Imprimir</button>
        <button onclick="window.close()" style="padding: 10px 20px; background-color: #6B7280; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">Cerrar</button>
    </div>

    <!-- Header -->
    <div class="header">
        <h1>{{ $invoice->business_name }}</h1>
        @if($invoice->business_tax_id)<p>RUC/NIT: {{ $invoice->business_tax_id }}</p>@endif
        @if($invoice->business_address)<p>{{ $invoice->business_address }}</p>@endif
        @if($invoice->business_phone)<p>Teléfono: {{ $invoice->business_phone }}</p>@endif
    </div>

    <!-- Invoice Info -->
    <div class="invoice-info">
        <div>
            <h3>CLIENTE</h3>
            <p><strong>{{ $invoice->customer_name ?? 'Cliente General' }}</strong></p>
            @if($invoice->customer_tax_id)<p>Documento: {{ $invoice->customer_tax_id }}</p>@endif
            @if($invoice->customer_address)<p>Dirección: {{ $invoice->customer_address }}</p>@endif
            @if($invoice->customer_phone)<p>Teléfono: {{ $invoice->customer_phone }}</p>@endif
            @if($invoice->customer_email)<p>Email: {{ $invoice->customer_email }}</p>@endif
        </div>
        <div class="invoice-number">
            <h2>FACTURA</h2>
            <p><strong>Número:</strong> {{ $invoice->invoice_number }}</p>
            <p><strong>Fecha:</strong> {{ $invoice->invoice_date->format('d/m/Y') }}</p>
            @if($invoice->due_date)<p><strong>Vencimiento:</strong> {{ $invoice->due_date->format('d/m/Y') }}</p>@endif
            <p><strong>Estado:</strong> 
                @if($invoice->status == 'paid')
                    <span style="color: green;">PAGADA</span>
                @elseif($invoice->status == 'pending')
                    <span style="color: orange;">PENDIENTE</span>
                @else
                    <span style="color: red;">CANCELADA</span>
                @endif
            </p>
        </div>
    </div>

    <!-- Products Table -->
    <table>
        <thead>
            <tr>
                <th>Descripción</th>
                <th class="text-center">Cantidad</th>
                <th class="text-right">Precio Unitario</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->sale->details as $detail)
            <tr>
                <td>{{ $detail->product->name }}</td>
                <td class="text-center">{{ $detail->quantity }}</td>
                <td class="text-right">${{ number_format($detail->unit_price, 2) }}</td>
                <td class="text-right">${{ number_format($detail->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals -->
    <div class="totals">
        <table>
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">${{ number_format($invoice->subtotal, 2) }}</td>
            </tr>
            @if($invoice->discount > 0)
            <tr>
                <td>Descuento:</td>
                <td class="text-right" style="color: red;">-${{ number_format($invoice->discount, 2) }}</td>
            </tr>
            @endif
            @if($invoice->tax > 0)
            <tr>
                <td>Impuesto:</td>
                <td class="text-right">${{ number_format($invoice->tax, 2) }}</td>
            </tr>
            @endif
            <tr class="total-row">
                <td>TOTAL:</td>
                <td class="text-right">${{ number_format($invoice->total, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- Notes -->
    @if($invoice->notes)
    <div class="notes">
        <strong>Notas:</strong><br>
        {{ $invoice->notes }}
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>Gracias por su compra</p>
        <p>Este documento es una representación impresa de una factura electrónica</p>
        <p>Generado el {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <script>
        // Auto print on load (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
