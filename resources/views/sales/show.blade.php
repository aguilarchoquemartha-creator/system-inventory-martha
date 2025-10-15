<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Venta #{{ $sale->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm">
                <div class="px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('sales.index') }}" class="text-gray-600 hover:text-gray-900">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                            </a>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800">Venta #{{ $sale->id }}</h1>
                                <p class="text-gray-600 mt-1">{{ $sale->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <button onclick="window.print()" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                                Imprimir
                            </button>
                            @if($sale->status !== 'cancelled')
                            <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('¿Estás seguro de cancelar esta venta?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                                    Cancelar Venta
                                </button>
                            </form>
                            @endif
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

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Sale Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Products -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Productos</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Precio Unit.</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($sale->details as $detail)
                                        <tr>
                                            <td class="px-4 py-3 text-sm text-gray-900">{{ $detail->product->name }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-700">{{ $detail->quantity }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-700">${{ number_format($detail->unit_price, 2) }}</td>
                                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">${{ number_format($detail->subtotal, 2) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="bg-gray-50">
                                        <tr>
                                            <td colspan="3" class="px-4 py-3 text-right text-sm font-medium text-gray-700">Subtotal:</td>
                                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">${{ number_format($sale->subtotal, 2) }}</td>
                                        </tr>
                                        @if($sale->discount > 0)
                                        <tr>
                                            <td colspan="3" class="px-4 py-3 text-right text-sm font-medium text-gray-700">Descuento:</td>
                                            <td class="px-4 py-3 text-sm font-semibold text-red-600">-${{ number_format($sale->discount, 2) }}</td>
                                        </tr>
                                        @endif
                                        <tr class="border-t-2">
                                            <td colspan="3" class="px-4 py-3 text-right text-lg font-bold text-gray-800">Total:</td>
                                            <td class="px-4 py-3 text-lg font-bold text-green-600">${{ number_format($sale->total, 2) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Notes -->
                        @if($sale->notes)
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Notas</h3>
                            <p class="text-gray-700">{{ $sale->notes }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Sale Info -->
                    <div class="space-y-6">
                        <!-- Status -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Estado</h3>
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium
                                @if($sale->status === 'completed') bg-green-100 text-green-800
                                @elseif($sale->status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                @if($sale->status === 'completed') ✓ Completada
                                @elseif($sale->status === 'pending') ⏱ Pendiente
                                @else ✗ Cancelada
                                @endif
                            </span>
                        </div>

                        <!-- Customer Info -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Cliente</h3>
                            @if($sale->customer)
                                <div class="space-y-2">
                                    <p class="text-sm">
                                        <span class="text-gray-600">Nombre:</span>
                                        <span class="font-medium text-gray-900">{{ $sale->customer->name }}</span>
                                    </p>
                                    @if($sale->customer->phone)
                                    <p class="text-sm">
                                        <span class="text-gray-600">Teléfono:</span>
                                        <span class="font-medium text-gray-900">{{ $sale->customer->phone }}</span>
                                    </p>
                                    @endif
                                    <a href="{{ route('customers.show', $sale->customer) }}" class="inline-block mt-2 text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                        Ver perfil del cliente →
                                    </a>
                                </div>
                            @else
                                <p class="text-gray-500">Cliente General</p>
                            @endif
                        </div>

                        <!-- Payment Info -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Información de Pago</h3>
                            <div class="space-y-2">
                                <p class="text-sm">
                                    <span class="text-gray-600">Método:</span>
                                    <span class="font-medium text-gray-900 capitalize">
                                        @if($sale->payment_method === 'cash') Efectivo
                                        @elseif($sale->payment_method === 'card') Tarjeta
                                        @elseif($sale->payment_method === 'transfer') Transferencia
                                        @elseif($sale->payment_method === 'credit') Crédito
                                        @endif
                                    </span>
                                </p>
                                <p class="text-sm">
                                    <span class="text-gray-600">Vendedor:</span>
                                    <span class="font-medium text-gray-900">{{ $sale->user->name }}</span>
                                </p>
                                <p class="text-sm">
                                    <span class="text-gray-600">Fecha:</span>
                                    <span class="font-medium text-gray-900">{{ $sale->created_at->format('d/m/Y H:i:s') }}</span>
                                </p>
                            </div>
                        </div>

                        <!-- Summary -->
                        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-sm p-6 text-white">
                            <h3 class="text-lg font-bold mb-2">Total de la Venta</h3>
                            <p class="text-4xl font-bold">${{ number_format($sale->total, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .print-area, .print-area * {
                visibility: visible;
            }
            .print-area {
                position: absolute;
                left: 0;
                top: 0;
            }
        }
    </style>
</body>
</html>
