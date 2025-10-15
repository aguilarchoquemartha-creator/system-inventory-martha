<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Método de Pago</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm">
                <div class="px-8 py-6">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('payment-methods.index') }}" class="text-gray-600 hover:text-gray-900">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Editar Método de Pago</h1>
                            <p class="text-gray-600 mt-1">Modifica la configuración del método</p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-8">
                <div class="max-w-3xl mx-auto">
                    <div class="bg-white rounded-xl shadow-sm p-8">
                        <form method="POST" action="{{ route('payment-methods.update', $paymentMethod) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nombre del Método *</label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $paymentMethod->name) }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('name') border-red-500 @enderror">
                                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Tipo de Método *</label>
                                    <select id="type" name="type" required onchange="toggleFields()"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                        <option value="cash" {{ old('type', $paymentMethod->type) == 'cash' ? 'selected' : '' }}>Efectivo</option>
                                        <option value="card" {{ old('type', $paymentMethod->type) == 'card' ? 'selected' : '' }}>Tarjeta</option>
                                        <option value="transfer" {{ old('type', $paymentMethod->type) == 'transfer' ? 'selected' : '' }}>Transferencia Bancaria</option>
                                        <option value="qr" {{ old('type', $paymentMethod->type) == 'qr' ? 'selected' : '' }}>Código QR (Yape/Plin)</option>
                                        <option value="other" {{ old('type', $paymentMethod->type) == 'other' ? 'selected' : '' }}>Otro</option>
                                    </select>
                                </div>

                                <div class="md:col-span-2">
                                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                                    <textarea id="description" name="description" rows="2"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('description', $paymentMethod->description) }}</textarea>
                                </div>

                                <div id="transfer-fields" class="md:col-span-2 space-y-4 hidden">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-2">Banco</label>
                                            <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name', $paymentMethod->bank_name) }}"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                        </div>
                                        <div>
                                            <label for="account_number" class="block text-sm font-medium text-gray-700 mb-2">Número de Cuenta</label>
                                            <input type="text" id="account_number" name="account_number" value="{{ old('account_number', $paymentMethod->account_number) }}"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                        </div>
                                    </div>
                                    <div>
                                        <label for="account_holder" class="block text-sm font-medium text-gray-700 mb-2">Titular de la Cuenta</label>
                                        <input type="text" id="account_holder" name="account_holder" value="{{ old('account_holder', $paymentMethod->account_holder) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    </div>
                                </div>

                                <div id="qr-field" class="md:col-span-2 hidden">
                                    <label for="qr_code" class="block text-sm font-medium text-gray-700 mb-2">Código QR</label>
                                    @if($paymentMethod->qr_code_path)
                                        <div class="mb-4">
                                            <p class="text-sm text-gray-600 mb-2">QR Actual:</p>
                                            <img src="{{ asset('storage/' . $paymentMethod->qr_code_path) }}" alt="QR Code" class="h-32 w-32 border rounded-lg">
                                        </div>
                                    @endif
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-indigo-400 transition">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="qr_code" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500">
                                                    <span>{{ $paymentMethod->qr_code_path ? 'Cambiar imagen' : 'Subir imagen' }}</span>
                                                    <input id="qr_code" name="qr_code" type="file" accept="image/*" class="sr-only" onchange="previewQR(event)">
                                                </label>
                                            </div>
                                            <p class="text-xs text-gray-500">PNG, JPG hasta 2MB</p>
                                        </div>
                                    </div>
                                    <div id="qr-preview" class="mt-4 hidden">
                                        <img id="qr-preview-img" class="mx-auto h-48 w-48 object-contain border rounded-lg">
                                    </div>
                                </div>

                                <div class="md:col-span-2">
                                    <label for="instructions" class="block text-sm font-medium text-gray-700 mb-2">Instrucciones para el Cliente</label>
                                    <textarea id="instructions" name="instructions" rows="3"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('instructions', $paymentMethod->instructions) }}</textarea>
                                </div>

                                <div>
                                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Orden de Visualización</label>
                                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $paymentMethod->sort_order) }}" min="0"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>

                                <div class="flex items-center">
                                    <label class="flex items-center space-x-3 cursor-pointer">
                                        <input type="checkbox" name="active" value="1" {{ old('active', $paymentMethod->active) ? 'checked' : '' }}
                                            class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                        <span class="text-sm font-medium text-gray-700">Método activo</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex items-center justify-end space-x-4 pt-6 mt-6 border-t">
                                <a href="{{ route('payment-methods.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">Cancelar</a>
                                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">Actualizar Método</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleFields() {
            const type = document.getElementById('type').value;
            const transferFields = document.getElementById('transfer-fields');
            const qrField = document.getElementById('qr-field');

            transferFields.classList.add('hidden');
            qrField.classList.add('hidden');

            if (type === 'transfer') {
                transferFields.classList.remove('hidden');
            } else if (type === 'qr') {
                transferFields.classList.remove('hidden');
                qrField.classList.remove('hidden');
            }
        }

        function previewQR(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('qr-preview').classList.remove('hidden');
                    document.getElementById('qr-preview-img').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }

        document.addEventListener('DOMContentLoaded', toggleFields);
    </script>
</body>
</html>
