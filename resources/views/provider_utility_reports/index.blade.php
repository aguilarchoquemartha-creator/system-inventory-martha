<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Utilidades por Proveedor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm">
                <div class="px-8 py-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Reporte de Utilidades por Proveedor</h1>
                            <p class="text-gray-600 mt-1">Análisis de ganancias por proveedor</p>
                        </div>
                        <div class="flex space-x-3">
                            <form method="GET" action="{{ route('provider-utility-reports.pdf') }}" class="flex space-x-2">
                                <input type="date" name="start_date" value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}" class="px-3 py-2 border border-gray-300 rounded-lg">
                                <input type="date" name="end_date" value="{{ request('end_date', now()->endOfMonth()->format('Y-m-d')) }}" class="px-3 py-2 border border-gray-300 rounded-lg">
                                <select name="supplier_id" class="px-3 py-2 border border-gray-300 rounded-lg">
                                    <option value="">Todos los proveedores</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium flex items-center space-x-2">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Exportar PDF</span>
                                </button>
                            </form>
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

                <!-- Search -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <form method="GET" action="{{ route('provider-utility-reports.index') }}" class="flex gap-4">
                        <div class="flex-1">
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Buscar por nombre de proveedor..."
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            >
                        </div>
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                            Buscar
                        </button>
                        @if(request('search'))
                            <a href="{{ route('provider-utility-reports.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">
                                Limpiar
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Suppliers with Utility Summary -->
                <div class="space-y-6">
                    @foreach($suppliers as $supplier)
                        @php
                            $purchases = $supplier->purchases->whereNotNull('unit_cost')->whereNotNull('total_profit');
                            if ($purchases->isEmpty()) continue;
                        @endphp

                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $supplier->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $supplier->contact_name }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-green-600">
                                        {{ currency($purchases->sum('total_profit')) }}
                                    </div>
                                    <div class="text-sm text-gray-600">Utilidad Total</div>
                                </div>
                            </div>

                            <div class="grid grid-cols-4 gap-4 mb-4">
                                <div class="text-center p-3 bg-blue-50 rounded-lg">
                                    <div class="text-lg font-semibold text-blue-600">{{ $purchases->count() }}</div>
                                    <div class="text-xs text-gray-600">Compras</div>
                                </div>
                                <div class="text-center p-3 bg-green-50 rounded-lg">
                                    <div class="text-lg font-semibold text-green-600">{{ currency($purchases->sum('total')) }}</div>
                                    <div class="text-xs text-gray-600">Ingresos</div>
                                </div>
                                <div class="text-center p-3 bg-red-50 rounded-lg">
                                    <div class="text-lg font-semibold text-red-600">{{ currency($purchases->sum('unit_cost') * $purchases->sum('quantity')) }}</div>
                                    <div class="text-xs text-gray-600">Costos</div>
                                </div>
                                <div class="text-center p-3 bg-purple-50 rounded-lg">
                                    <div class="text-lg font-semibold text-purple-600">{{ round($purchases->avg('profit_margin'), 1) }}%</div>
                                    <div class="text-xs text-gray-600">Margen Prom.</div>
                                </div>
                            </div>

                            <!-- Recent purchases for this supplier -->
                            <div class="border-t pt-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-3">Compras Recientes</h4>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="border-b">
                                                <th class="text-left py-2">Fecha</th>
                                                <th class="text-left py-2">Producto</th>
                                                <th class="text-right py-2">Cantidad</th>
                                                <th class="text-right py-2">Costo</th>
                                                <th class="text-right py-2">Precio</th>
                                                <th class="text-right py-2">Utilidad</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($purchases->take(5) as $purchase)
                                                <tr class="border-b border-gray-100">
                                                    <td class="py-2">{{ $purchase->created_at->format('d/m/Y') }}</td>
                                                    <td class="py-2">{{ $purchase->product->name }}</td>
                                                    <td class="py-2 text-right">{{ $purchase->quantity }}</td>
                                                    <td class="py-2 text-right">{{ currency($purchase->unit_cost) }}</td>
                                                    <td class="py-2 text-right">{{ currency($purchase->unit_price) }}</td>
                                                    <td class="py-2 text-right font-semibold text-green-600">{{ currency($purchase->total_profit) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($suppliers->isEmpty())
                        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                            <svg class="h-12 w-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <p class="text-gray-500">No hay proveedores con datos de utilidades</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
