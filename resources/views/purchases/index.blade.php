<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compras</title>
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
                            <h1 class="text-2xl font-bold text-gray-800">Compras a Proveedores</h1>
                            <p class="text-gray-600 mt-1">Registra las compras de inventario</p>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('purchases.pdf') }}" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium flex items-center space-x-2">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                <span>Exportar PDF</span>
                            </a>
                            <button onclick="document.getElementById('purchaseModal').classList.remove('hidden')" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium flex items-center space-x-2">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                <span>Nueva Compra</span>
                            </button>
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

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                        <p class="text-red-700">{{ session('error') }}</p>
                    </div>
                @endif

                <!-- Search -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <form method="GET" action="{{ route('purchases.index') }}" class="flex gap-4">
                        <div class="flex-1">
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}"
                                placeholder="Buscar por producto o proveedor..."
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            >
                        </div>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                            Buscar
                        </button>
                        @if(request('search'))
                            <a href="{{ route('purchases.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition font-medium">
                                Limpiar
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Purchases Table -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Precio Unit.</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Costo Unit.</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Margen</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilidad</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Proveedor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Método Pago</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuario</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($purchases as $purchase)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $purchase->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $purchase->product->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $purchase->product->code }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-600">
                                        {{ $purchase->quantity }} unidades
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        ${{ number_format($purchase->unit_price, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        ${{ number_format($purchase->unit_cost ?? 0, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $purchase->profit_margin ?? 0 }}%
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">
                                        ${{ number_format($purchase->total_profit ?? 0, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">
                                        ${{ number_format($purchase->total, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $purchase->supplier ?? 'No especificado' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $purchase->paymentMethodProvider->name ?? 'No especificado' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $purchase->user->name }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="px-6 py-12 text-center">
                                        <svg class="h-12 w-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                        <p class="text-gray-500">No hay compras registradas</p>
                                        <button onclick="document.getElementById('purchaseModal').classList.remove('hidden')" class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                            Registrar primera compra
                                        </button>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($purchases->hasPages())
                        <div class="px-6 py-4 border-t border-gray-200">
                            {{ $purchases->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Purchase Modal -->
    <div id="purchaseModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">Registrar Nueva Compra</h3>
                <button onclick="document.getElementById('purchaseModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('purchases.store') }}">
                @csrf
                
                <div class="space-y-4">
                    <!-- Product -->
                    <div>
                        <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Producto *
                        </label>
                        <select 
                            name="product_id" 
                            id="product_id" 
                            required
                            onchange="updateProductInfo()"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('product_id') border-red-500 @enderror"
                        >
                            <option value="">Seleccionar producto</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" 
                                        data-price="{{ $product->purchase_price }}"
                                        data-stock="{{ $product->stock }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Stock: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Quantity -->
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                                Cantidad *
                            </label>
                            <input 
                                type="number" 
                                name="quantity" 
                                id="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                required
                                onchange="calculateTotal()"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('quantity') border-red-500 @enderror"
                            >
                            @error('quantity')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Unit Price -->
                        <div>
                            <label for="unit_price" class="block text-sm font-medium text-gray-700 mb-2">
                                Precio Unitario *
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-gray-500">$</span>
                                <input 
                                    type="number" 
                                    name="unit_price" 
                                    id="unit_price"
                                    value="{{ old('unit_price') }}"
                                    step="0.01"
                                    min="0"
                                    required
                                    onchange="calculateTotal()"
                                    class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('unit_price') border-red-500 @enderror"
                                >
                            </div>
                            @error('unit_price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Unit Cost -->
                        <div>
                            <label for="unit_cost" class="block text-sm font-medium text-gray-700 mb-2">
                                Costo Unitario
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-gray-500">$</span>
                                <input
                                    type="number"
                                    name="unit_cost"
                                    id="unit_cost"
                                    value="{{ old('unit_cost') }}"
                                    step="0.01"
                                    min="0"
                                    onchange="calculateProfit()"
                                    class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    placeholder="Costo real del proveedor"
                                >
                            </div>
                        </div>

                        <!-- Profit Margin -->
                        <div>
                            <label for="profit_margin" class="block text-sm font-medium text-gray-700 mb-2">
                                Margen de Ganancia (%)
                            </label>
                            <div class="relative">
                                <input
                                    type="number"
                                    name="profit_margin"
                                    id="profit_margin"
                                    value="{{ old('profit_margin') }}"
                                    step="0.1"
                                    min="0"
                                    max="100"
                                    onchange="calculateProfit()"
                                    class="w-full pr-8 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    placeholder="15.5"
                                >
                                <span class="absolute right-3 top-3 text-gray-500">%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Profit Display -->
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div>
                                <div class="text-sm text-gray-600">Costo Total</div>
                                <div id="totalCostDisplay" class="text-lg font-semibold text-gray-900">Bs 0.00</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Precio Venta</div>
                                <div id="sellingPriceDisplay" class="text-lg font-semibold text-green-600">Bs 0.00</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Utilidad Total</div>
                                <div id="totalProfitDisplay" class="text-lg font-semibold text-blue-600">Bs 0.00</div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method Provider -->
                    <div>
                        <label for="payment_method_provider_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Método de Pago
                        </label>
                        <select
                            name="payment_method_provider_id"
                            id="payment_method_provider_id"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        >
                            <option value="">Seleccionar método de pago</option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method->id }}" {{ old('payment_method_provider_id') == $method->id ? 'selected' : '' }}>
                                    {{ $method->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                            Notas
                        </label>
                        <textarea 
                            name="notes" 
                            id="notes"
                            rows="2"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Notas adicionales..."
                        >{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="document.getElementById('purchaseModal').classList.add('hidden')" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                        Cancelar
                    </button>
                    <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                        Registrar Compra
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateProductInfo() {
            const select = document.getElementById('product_id');
            const option = select.options[select.selectedIndex];
            
            if (option.value) {
                const price = option.dataset.price;
                document.getElementById('unit_price').value = price;
                calculateTotal();
            }
        }

        function calculateTotal() {
            const quantity = parseFloat(document.getElementById('quantity').value) || 0;
            const unitPrice = parseFloat(document.getElementById('unit_price').value) || 0;
            const total = quantity * unitPrice;
            
            document.getElementById('totalDisplay').textContent = '$' + total.toFixed(2);
            calculateProfit();
        }

        function calculateProfit() {
            const quantity = parseFloat(document.getElementById('quantity').value) || 0;
            const unitPrice = parseFloat(document.getElementById('unit_price').value) || 0;
            const unitCost = parseFloat(document.getElementById('unit_cost').value) || 0;
            const profitMargin = parseFloat(document.getElementById('profit_margin').value) || 0;

            const totalCost = quantity * unitCost;
            const totalProfit = quantity * (unitPrice - unitCost);
            const sellingPrice = unitCost * (1 + profitMargin / 100);

            document.getElementById('totalCostDisplay').textContent = '$' + totalCost.toFixed(2);
            document.getElementById('sellingPriceDisplay').textContent = '$' + sellingPrice.toFixed(2);
            document.getElementById('totalProfitDisplay').textContent = '$' + totalProfit.toFixed(2);

            // Auto-fill unit price if profit margin is entered and unit price is empty
            if (profitMargin > 0 && unitPrice === 0 && unitCost > 0) {
                const calculatedPrice = unitCost * (1 + profitMargin / 100);
                document.getElementById('unit_price').value = calculatedPrice.toFixed(2);
                calculateTotal();
            }
        }

        // Initialize if there's old input
        @if(old('product_id'))
            updateProductInfo();
        @endif
    </script>
</body>
</html>
