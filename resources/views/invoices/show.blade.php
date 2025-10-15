<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura {{ $invoice->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm">
                <div class="px-8 py-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-900">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                            </a>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800">Factura {{ $invoice->invoice_number }}</h1>
                                <p class="text-gray-600 mt-1">Detalles de la factura</p>
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('invoices.print', $invoice) }}" target="_blank" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">Imprimir</a>
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <p class="text-green-700">{{ session('success') }}</p>
                    </div>
                @endif

                <div class="max-w-4xl mx-auto">
                    <!-- Invoice Header -->
                    <div class="bg-white rounded-xl shadow-sm p-8 mb-6">
                        <div class="grid grid-cols-2 gap-8 mb-8">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-4">{{ $invoice->business_name }}</h3>
                                @if($invoice->business_tax_id)<p class="text-sm text-gray-600">RUC: {{ $invoice->business_tax_id }}</p>@endif
                                @if($invoice->business_address)<p class="text-sm text-gray-600">{{ $invoice->business_address }}</p>@endif
                                @if($invoice->business_phone)<p class="text-sm text-gray-600">Tel: {{ $invoice->business_phone }}</p>@endif
                            </div>
                            <div class="text-right">
                                <h2 class="text-2xl font-bold text-indigo-600 mb-2">FACTURA</h2>
                                <p class="text-sm text-gray-600">Número: <span class="font-semibold">{{ $invoice->invoice_number }}</span></p>
                                <p class="text-sm text-gray-600">Fecha: <span class="font-semibold">{{ $invoice->invoice_date->format('d/m/Y') }}</span></p>
                                @if($invoice->due_date)<p class="text-sm text-gray-600">Vencimiento: <span class="font-semibold">{{ $invoice->due_date->format('d/m/Y') }}</span></p>@endif
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-6 mb-6">
                            <h4 class="text-sm font-semibold text-gray-700 mb-2">CLIENTE:</h4>
                            <p class="text-sm font-medium text-gray-900">{{ $invoice->customer_name ?? 'Cliente General' }}</p>
                            @if($invoice->customer_tax_id)<p class="text-sm text-gray-600">Doc: {{ $invoice->customer_tax_id }}</p>@endif
                            @if($invoice->customer_address)<p class="text-sm text-gray-600">{{ $invoice->customer_address }}</p>@endif
                            @if($invoice->customer_phone)<p class="text-sm text-gray-600">Tel: {{ $invoice->customer_phone }}</p>@endif
                        </div>

                        <!-- Products -->
                        <div class="border-t border-gray-200 pt-6">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Producto</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Cant.</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Precio</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($invoice->sale->details as $detail)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $detail->product->name }}</td>
                                        <td class="px-4 py-3 text-sm text-center text-gray-600">{{ $detail->quantity }}</td>
                                        <td class="px-4 py-3 text-sm text-right text-gray-600">${{ number_format($detail->unit_price, 2) }}</td>
                                        <td class="px-4 py-3 text-sm text-right font-medium text-gray-900">${{ number_format($detail->subtotal, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Totals -->
                        <div class="border-t border-gray-200 pt-6 mt-6">
                            <div class="flex justify-end">
                                <div class="w-64 space-y-2">
                                    <div class="flex justify-between text-sm"><span class="text-gray-600">Subtotal:</span><span class="font-medium">${{ number_format($invoice->subtotal, 2) }}</span></div>
                                    @if($invoice->discount > 0)<div class="flex justify-between text-sm"><span class="text-gray-600">Descuento:</span><span class="font-medium text-red-600">-${{ number_format($invoice->discount, 2) }}</span></div>@endif
                                    @if($invoice->tax > 0)<div class="flex justify-between text-sm"><span class="text-gray-600">Impuesto:</span><span class="font-medium">${{ number_format($invoice->tax, 2) }}</span></div>@endif
                                    <div class="flex justify-between text-lg font-bold border-t pt-2"><span>TOTAL:</span><span class="text-indigo-600">${{ number_format($invoice->total, 2) }}</span></div>
                                </div>
                            </div>
                        </div>

                        @if($invoice->notes)
                        <div class="border-t border-gray-200 pt-6 mt-6">
                            <p class="text-sm text-gray-600"><strong>Notas:</strong> {{ $invoice->notes }}</p>
                        </div>
                        @endif

                        <!-- Status -->
                        <div class="border-t border-gray-200 pt-6 mt-6">
                            <form method="POST" action="{{ route('invoices.updateStatus', $invoice) }}" class="flex items-center space-x-4">
                                @csrf
                                <label class="text-sm font-medium text-gray-700">Estado:</label>
                                <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                    <option value="pending" {{ $invoice->status == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>Pagada</option>
                                    <option value="cancelled" {{ $invoice->status == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                                </select>
                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-medium">Actualizar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
