<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Factura</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm">
                <div class="px-8 py-6">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-900">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Nueva Factura</h1>
                            <p class="text-gray-600 mt-1">Genera una factura desde una venta</p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-8">
                <div class="max-w-4xl mx-auto">
                    <div class="bg-white rounded-xl shadow-sm p-8">
                        <form method="POST" action="{{ route('invoices.store') }}">
                            @csrf

                            @if($sale)
                                <input type="hidden" name="sale_id" value="{{ $sale->id }}">
                                
                                <!-- Sale Info -->
                                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                                    <h3 class="font-semibold text-blue-900 mb-2">Información de la Venta</h3>
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div><span class="text-blue-700">Venta #:</span> <span class="font-medium">{{ $sale->id }}</span></div>
                                        <div><span class="text-blue-700">Total:</span> <span class="font-medium">${{ number_format($sale->total, 2) }}</span></div>
                                        <div><span class="text-blue-700">Cliente:</span> <span class="font-medium">{{ $sale->customer->name ?? 'Cliente General' }}</span></div>
                                        <div><span class="text-blue-700">Fecha:</span> <span class="font-medium">{{ $sale->created_at->format('d/m/Y') }}</span></div>
                                    </div>
                                </div>
                            @else
                                <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded">
                                    <p class="text-yellow-700">Selecciona una venta desde el historial de ventas para generar su factura.</p>
                                    <a href="{{ route('sales.index') }}" class="mt-2 inline-block text-yellow-800 font-medium hover:underline">Ir al historial de ventas →</a>
                                </div>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Invoice Date -->
                                <div>
                                    <label for="invoice_date" class="block text-sm font-medium text-gray-700 mb-2">Fecha de Factura *</label>
                                    <input type="date" id="invoice_date" name="invoice_date" value="{{ old('invoice_date', date('Y-m-d')) }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('invoice_date') border-red-500 @enderror">
                                    @error('invoice_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>

                                <!-- Due Date -->
                                <div>
                                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">Fecha de Vencimiento</label>
                                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>

                                <!-- Business Name -->
                                <div class="md:col-span-2">
                                    <label for="business_name" class="block text-sm font-medium text-gray-700 mb-2">Nombre del Negocio *</label>
                                    <input type="text" id="business_name" name="business_name" value="{{ old('business_name', 'Tienda de Barrio Martha') }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('business_name') border-red-500 @enderror">
                                    @error('business_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>

                                <!-- Business Tax ID -->
                                <div>
                                    <label for="business_tax_id" class="block text-sm font-medium text-gray-700 mb-2">RUC/NIT del Negocio</label>
                                    <input type="text" id="business_tax_id" name="business_tax_id" value="{{ old('business_tax_id') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>

                                <!-- Business Phone -->
                                <div>
                                    <label for="business_phone" class="block text-sm font-medium text-gray-700 mb-2">Teléfono del Negocio</label>
                                    <input type="text" id="business_phone" name="business_phone" value="{{ old('business_phone') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>

                                <!-- Business Address -->
                                <div class="md:col-span-2">
                                    <label for="business_address" class="block text-sm font-medium text-gray-700 mb-2">Dirección del Negocio</label>
                                    <textarea id="business_address" name="business_address" rows="2"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('business_address') }}</textarea>
                                </div>

                                <!-- Notes -->
                                <div class="md:col-span-2">
                                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notas Adicionales</label>
                                    <textarea id="notes" name="notes" rows="3"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('notes') }}</textarea>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="flex items-center justify-end space-x-4 pt-6 mt-6 border-t">
                                <a href="{{ route('invoices.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">Cancelar</a>
                                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium" {{ !$sale ? 'disabled' : '' }}>Generar Factura</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
