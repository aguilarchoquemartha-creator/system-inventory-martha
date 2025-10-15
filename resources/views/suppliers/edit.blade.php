<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Proveedor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm">
                <div class="px-8 py-6">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('suppliers.index') }}" class="text-gray-600 hover:text-gray-900">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Editar Proveedor</h1>
                            <p class="text-gray-600 mt-1">Modifica los datos del proveedor</p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-8">
                <div class="max-w-3xl mx-auto">
                    <div class="bg-white rounded-xl shadow-sm p-8">
                        <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Name -->
                                <div class="md:col-span-2">
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nombre del Proveedor *</label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $supplier->name) }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('name') border-red-500 @enderror">
                                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>

                                <!-- Contact Name -->
                                <div>
                                    <label for="contact_name" class="block text-sm font-medium text-gray-700 mb-2">Persona de Contacto</label>
                                    <input type="text" id="contact_name" name="contact_name" value="{{ old('contact_name', $supplier->contact_name) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Teléfono</label>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone', $supplier->phone) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email', $supplier->email) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('email') border-red-500 @enderror">
                                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>

                                <!-- Tax ID -->
                                <div>
                                    <label for="tax_id" class="block text-sm font-medium text-gray-700 mb-2">RUC/NIT</label>
                                    <input type="text" id="tax_id" name="tax_id" value="{{ old('tax_id', $supplier->tax_id) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>

                                <!-- Address -->
                                <div class="md:col-span-2">
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Dirección</label>
                                    <textarea id="address" name="address" rows="2"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('address', $supplier->address) }}</textarea>
                                </div>

                                <!-- Notes -->
                                <div class="md:col-span-2">
                                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notas</label>
                                    <textarea id="notes" name="notes" rows="3"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('notes', $supplier->notes) }}</textarea>
                                </div>

                                <!-- Active -->
                                <div class="md:col-span-2">
                                    <label class="flex items-center space-x-3">
                                        <input type="checkbox" name="active" value="1" {{ old('active', $supplier->active) ? 'checked' : '' }}
                                            class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                        <span class="text-sm font-medium text-gray-700">Proveedor activo</span>
                                    </label>
                                </div>
                            </div>

                            @if($supplier->purchases()->count() > 0)
                                <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                                    <p class="text-blue-700 text-sm">
                                        <strong>Nota:</strong> Este proveedor tiene {{ $supplier->purchases()->count() }} compra(s) asociada(s).
                                    </p>
                                </div>
                            @endif

                            <!-- Buttons -->
                            <div class="flex items-center justify-end space-x-4 pt-6 mt-6 border-t">
                                <a href="{{ route('suppliers.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">Cancelar</a>
                                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">Actualizar Proveedor</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
