<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm">
                <div class="px-8 py-6">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('sales.index') }}" class="text-gray-600 hover:text-gray-900">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Punto de Venta</h1>
                            <p class="text-gray-600 mt-1">Registra una nueva venta</p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-8">
                @if(session('error'))
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                        <p class="text-red-700">{{ session('error') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('sales.store') }}" id="saleForm">
                    @csrf
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Products Section -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Search Products -->
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="text-lg font-bold text-gray-800 mb-4">Buscar Productos</h3>
                                <input 
                                    type="text" 
                                    id="searchProduct"
                                    placeholder="Buscar por nombre o código..."
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                >
                            </div>

                            <!-- Products Grid -->
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="text-lg font-bold text-gray-800 mb-4">Productos Disponibles</h3>
                                <div id="productsGrid" class="grid grid-cols-2 md:grid-cols-3 gap-4 max-h-96 overflow-y-auto">
                                    @foreach($products as $product)
                                    <div class="product-card border border-gray-200 rounded-lg p-4 hover:border-indigo-500 hover:shadow-md transition cursor-pointer"
                                         data-id="{{ $product->id }}"
                                         data-name="{{ $product->name }}"
                                         data-price="{{ $product->sale_price }}"
                                         data-stock="{{ $product->stock }}"
                                         onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->sale_price }}, {{ $product->stock }})">
                                        <div class="text-center">
                                            <div class="h-16 w-16 mx-auto bg-indigo-100 rounded-full flex items-center justify-center mb-2">
                                                <svg class="h-8 w-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                </svg>
                                            </div>
                                            <h4 class="font-semibold text-sm text-gray-800 mb-1">{{ $product->name }}</h4>
                                            <p class="text-xs text-gray-500 mb-1">{{ $product->code }}</p>
                                            <p class="text-lg font-bold text-green-600">${{ number_format($product->sale_price, 2) }}</p>
                                            <p class="text-xs text-gray-500">Stock: {{ $product->stock }}</p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Cart Section -->
                        <div class="space-y-6">
                            <!-- Customer Selection -->
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="text-lg font-bold text-gray-800 mb-4">Cliente</h3>
                                <select name="customer_id" id="customer_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                    <option value="">Cliente General</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Cart -->
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="text-lg font-bold text-gray-800 mb-4">Carrito de Compra</h3>
                                <div id="cartItems" class="space-y-3 mb-4 max-h-64 overflow-y-auto">
                                    <p class="text-gray-500 text-center py-8">No hay productos en el carrito</p>
                                </div>

                                <!-- Totals -->
                                <div class="border-t pt-4 space-y-2">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Subtotal:</span>
                                        <span class="font-semibold" id="subtotalDisplay">Bs 0.00</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Descuento:</span>
                                        <input 
                                            type="number" 
                                            name="discount" 
                                            id="discount"
                                            value="0"
                                            step="0.01"
                                            min="0"
                                            onchange="updateTotal()"
                                            class="w-24 px-2 py-1 border border-gray-300 rounded text-right"
                                        >
                                    </div>
                                    <div class="flex justify-between text-lg font-bold border-t pt-2">
                                        <span>Total:</span>
                                        <span class="text-green-600" id="totalDisplay">Bs 0.00</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="text-lg font-bold text-gray-800 mb-4">Método de Pago</h3>
                                <input type="hidden" name="payment_method_id" id="selectedPaymentMethod" value="">
                                <button type="button" onclick="openPaymentModal()" class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg hover:border-indigo-500 transition text-gray-600 hover:text-indigo-600 font-medium">
                                    <span id="paymentMethodText">Seleccionar Método de Pago</span>
                                </button>
                            </div>

                            <!-- Notes -->
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="text-lg font-bold text-gray-800 mb-4">Notas (Opcional)</h3>
                                <textarea 
                                    name="notes" 
                                    rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Notas adicionales..."
                                ></textarea>
                            </div>

                            <!-- Actions -->
                            <div class="space-y-3">
                                <button type="submit" id="submitBtn" class="w-full px-6 py-4 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-bold text-lg disabled:bg-gray-400" disabled>
                                    Completar Venta
                                </button>
                                <a href="{{ route('sales.index') }}" class="block w-full px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium text-center">
                                    Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b flex justify-between items-center sticky top-0 bg-white">
                <h2 class="text-2xl font-bold text-gray-800">Seleccionar Método de Pago</h2>
                <button onclick="closePaymentModal()" class="text-gray-500 hover:text-gray-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @php
                        $paymentMethods = \App\Models\PaymentMethod::active()->get();
                    @endphp
                    
                    @forelse($paymentMethods as $method)
                        <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-indigo-500 cursor-pointer transition" onclick="selectPaymentMethod({{ $method->id }}, '{{ $method->name }}', '{{ $method->type }}', {{ $method->id }})">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    @if($method->type == 'cash')
                                        <div class="h-12 w-12 bg-green-100 rounded-lg flex items-center justify-center">
                                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </div>
                                    @elseif($method->type == 'card')
                                        <div class="h-12 w-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                            </svg>
                                        </div>
                                    @elseif($method->type == 'qr')
                                        <div class="h-12 w-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                            <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                            </svg>
                                        </div>
                                    @elseif($method->type == 'transfer')
                                        <div class="h-12 w-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                            <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">{{ $method->name }}</h3>
                                    @if($method->description)
                                        <p class="text-sm text-gray-600 mt-1">{{ $method->description }}</p>
                                    @endif
                                    
                                    @if($method->type == 'qr' && $method->qr_code_path)
                                        <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                            <img src="{{ asset('storage/' . $method->qr_code_path) }}" alt="QR Code" class="w-32 h-32 mx-auto">
                                            @if($method->account_number)
                                                <p class="text-center text-sm text-gray-700 mt-2"><strong>{{ $method->account_number }}</strong></p>
                                            @endif
                                        </div>
                                    @endif
                                    
                                    @if($method->type == 'transfer')
                                        <div class="mt-2 text-sm space-y-1">
                                            @if($method->bank_name)<p class="text-gray-600"><strong>Banco:</strong> {{ $method->bank_name }}</p>@endif
                                            @if($method->account_number)<p class="text-gray-600"><strong>Cuenta:</strong> {{ $method->account_number }}</p>@endif
                                            @if($method->account_holder)<p class="text-gray-600"><strong>Titular:</strong> {{ $method->account_holder }}</p>@endif
                                        </div>
                                    @endif
                                    
                                    @if($method->instructions)
                                        <div class="mt-3 p-2 bg-blue-50 rounded text-xs text-blue-800">
                                            <strong>Instrucciones:</strong> {{ $method->instructions }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-8 text-gray-500">
                            <p>No hay métodos de pago configurados</p>
                            <a href="{{ route('payment-methods.create') }}" class="mt-2 inline-block text-indigo-600 hover:underline">Configurar métodos de pago</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = [];
        let subtotal = 0;

        function addToCart(id, name, price, stock) {
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                if (existingItem.quantity < stock) {
                    existingItem.quantity++;
                } else {
                    alert('No hay suficiente stock disponible');
                    return;
                }
            } else {
                cart.push({ id, name, price, quantity: 1, stock });
            }
            
            updateCart();
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            updateCart();
        }

        function updateQuantity(id, quantity) {
            const item = cart.find(item => item.id === id);
            if (item) {
                if (quantity > 0 && quantity <= item.stock) {
                    item.quantity = parseInt(quantity);
                    updateCart();
                } else if (quantity > item.stock) {
                    alert('No hay suficiente stock disponible');
                }
            }
        }

        function updateCart() {
            const cartItemsDiv = document.getElementById('cartItems');
            
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '<p class="text-gray-500 text-center py-8">No hay productos en el carrito</p>';
                document.getElementById('submitBtn').disabled = true;
            } else {
                let html = '';
                subtotal = 0;
                
                cart.forEach(item => {
                    const itemTotal = item.price * item.quantity;
                    subtotal += itemTotal;
                    
                    html += `
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <p class="font-semibold text-sm">${item.name}</p>
                                <p class="text-xs text-gray-500">$${item.price.toFixed(2)} c/u</p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <input 
                                    type="number" 
                                    value="${item.quantity}"
                                    min="1"
                                    max="${item.stock}"
                                    onchange="updateQuantity(${item.id}, this.value)"
                                    class="w-16 px-2 py-1 border border-gray-300 rounded text-center"
                                >
                                <button type="button" onclick="removeFromCart(${item.id})" class="text-red-600 hover:text-red-800">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="products[${cart.indexOf(item)}][id]" value="${item.id}">
                        <input type="hidden" name="products[${cart.indexOf(item)}][quantity]" value="${item.quantity}">
                    `;
                });
                
                cartItemsDiv.innerHTML = html;
                document.getElementById('submitBtn').disabled = false;
            }
            
            updateTotal();
        }

        function updateTotal() {
            const discount = parseFloat(document.getElementById('discount').value) || 0;
            const total = subtotal - discount;
            
            document.getElementById('subtotalDisplay').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('totalDisplay').textContent = '$' + total.toFixed(2);
        }

        // Search functionality
        document.getElementById('searchProduct').addEventListener('input', function(e) {
            const search = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.product-card');
            
            cards.forEach(card => {
                const name = card.dataset.name.toLowerCase();
                if (name.includes(search)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Payment Modal Functions
        function openPaymentModal() {
            document.getElementById('paymentModal').classList.remove('hidden');
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
        }

        function selectPaymentMethod(id, name, type, methodId) {
            document.getElementById('selectedPaymentMethod').value = id;
            document.getElementById('paymentMethodText').textContent = name;
            closePaymentModal();
        }

        // Validate form before submit
        document.getElementById('saleForm').addEventListener('submit', function(e) {
            if (!document.getElementById('selectedPaymentMethod').value) {
                e.preventDefault();
                alert('Por favor selecciona un método de pago');
                openPaymentModal();
            }
        });
    </script>
</body>
</html>
