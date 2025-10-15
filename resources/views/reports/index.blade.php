<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes y Ganancias</title>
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
                            <h1 class="text-2xl font-bold text-gray-800">Reportes y Ganancias</h1>
                            <p class="text-gray-600 mt-1">Análisis completo de tu negocio</p>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('reports.products') }}" class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium flex items-center space-x-2">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <span>Utilidad por Producto</span>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-8">
                <!-- Period Selector -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <form method="GET" action="{{ route('reports.index') }}" class="flex gap-4 items-end">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Período</label>
                            <select name="period" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>Diario</option>
                                <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>Semanal</option>
                                <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Mensual</option>
                                <option value="yearly" {{ $period === 'yearly' ? 'selected' : '' }}>Anual</option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fecha</label>
                            <input
                                type="date"
                                name="date"
                                value="{{ $date }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                            >
                        </div>
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                            Ver Reporte
                        </button>
                    </form>
                </div>

                <!-- Period Info -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>Período seleccionado:</strong>
                                @if($period === 'daily')
                                    Día {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                                @elseif($period === 'weekly')
                                    Semana del {{ \Carbon\Carbon::parse($date)->startOfWeek()->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($date)->endOfWeek()->format('d/m/Y') }}
                                @elseif($period === 'monthly')
                                    Mes {{ \Carbon\Carbon::parse($date)->format('m/Y') }}
                                @else
                                    Año {{ \Carbon\Carbon::parse($date)->format('Y') }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Ventas del Período</p>
                                <p class="text-2xl font-bold text-gray-800">{{ currency($data['total_sales']) }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $data['sales']->count() }} ventas</p>
                            </div>
                            <div class="h-12 w-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-red-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Compras del Período</p>
                                <p class="text-2xl font-bold text-gray-800">{{ currency($data['total_purchases']) }}</p>
                                <p class="text-xs text-gray-500 mt-1">Inversión</p>
                            </div>
                            <div class="h-12 w-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-{{ $data['profit'] >= 0 ? 'blue' : 'orange' }}-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Ganancia del Período</p>
                                <p class="text-2xl font-bold text-{{ $data['profit'] >= 0 ? 'blue' : 'orange' }}-600">{{ currency($data['profit']) }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $data['profit'] >= 0 ? 'Utilidad' : 'Pérdida' }}</p>
                            </div>
                            <div class="h-12 w-12 bg-{{ $data['profit'] >= 0 ? 'blue' : 'orange' }}-100 rounded-lg flex items-center justify-center">
                                <svg class="h-6 w-6 text-{{ $data['profit'] >= 0 ? 'blue' : 'orange' }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Margen de Ganancia</p>
                                <p class="text-2xl font-bold text-gray-800">
                                    {{ $data['total_sales'] > 0 ? number_format(($data['profit'] / $data['total_sales']) * 100, 1) : '0.0' }}%
                                </p>
                                <p class="text-xs text-gray-500 mt-1">Sobre ventas</p>
                            </div>
                            <div class="h-12 w-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daily/Weekly/Monthly/Yearly Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Hoy</p>
                                <p class="text-xl font-bold text-gray-800">{{ currency($stats['today_sales']) }}</p>
                                <p class="text-xs text-green-600">Ganancia: {{ currency($stats['today_profit']) }}</p>
                            </div>
                            <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Este Mes</p>
                                <p class="text-xl font-bold text-gray-800">{{ currency($stats['monthly_sales']) }}</p>
                                <p class="text-xs text-green-600">Ganancia: {{ currency($stats['monthly_profit']) }}</p>
                            </div>
                            <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Este Año</p>
                                <p class="text-xl font-bold text-gray-800">{{ currency($stats['yearly_sales']) }}</p>
                                <p class="text-xs text-green-600">Ganancia: {{ currency($stats['yearly_profit']) }}</p>
                            </div>
                            <div class="h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Promedio Diario</p>
                                <p class="text-xl font-bold text-gray-800">
                                    {{ currency($data['daily_sales']->count() > 0 ? $data['daily_sales']->avg('total') : 0) }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">Últimos {{ $data['daily_sales']->count() }} días</p>
                            </div>
                            <div class="h-10 w-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                <svg class="h-5 w-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Top Products -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Productos Más Vendidos</h3>
                        @if($topProducts->count() > 0)
                            <div class="space-y-3">
                                @foreach($topProducts as $product)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <p class="font-semibold text-sm text-gray-900">{{ $product->product->name ?? 'Producto #' . $product->product_id }}</p>
                                        <p class="text-xs text-gray-500">{{ $product->total_sold }} unidades vendidas</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-green-600">{{ currency($product->total_revenue) }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center text-gray-500 py-8">No hay datos en este período</p>
                        @endif
                    </div>

                    <!-- Chart -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            @if($period === 'daily')
                                Ventas Diarias (Últimos 30 días)
                            @elseif($period === 'weekly')
                                Ventas Semanales (Últimas 12 semanas)
                            @elseif($period === 'monthly')
                                Ventas Mensuales (Últimos 12 meses)
                            @else
                                Ventas Anuales
                            @endif
                        </h3>
                        @if(count($chartData) > 0)
                            <div class="space-y-2">
                                @foreach($chartData as $dataPoint)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">{{ $dataPoint['date'] }}</span>
                                    <div class="flex items-center space-x-4">
                                        <div class="text-right">
                                            <div class="text-sm font-semibold text-green-600">{{ currency($dataPoint['sales']) }}</div>
                                            <div class="text-xs text-gray-500">Ventas</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-semibold text-red-600">{{ currency($dataPoint['purchases']) }}</div>
                                            <div class="text-xs text-gray-500">Compras</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-semibold text-blue-600">{{ currency($dataPoint['profit']) }}</div>
                                            <div class="text-xs text-gray-500">Ganancia</div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center text-gray-500 py-8">No hay datos para mostrar</p>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
