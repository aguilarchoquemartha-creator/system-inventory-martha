<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Permiso</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm">
                <div class="px-8 py-6">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('permissions.index') }}" class="text-gray-600 hover:text-gray-900">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Nuevo Permiso</h1>
                            <p class="text-gray-600 mt-1">Crear un nuevo permiso del sistema</p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-8">
                <div class="max-w-2xl mx-auto">
                    <div class="bg-white rounded-xl shadow-sm p-8">
                        <form method="POST" action="{{ route('permissions.store') }}">
                            @csrf

                            <!-- Name -->
                            <div class="mb-6">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nombre del Permiso *
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('name') border-red-500 @enderror"
                                    placeholder="Ej: users.create"
                                >
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Display Name -->
                            <div class="mb-6">
                                <label for="display_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nombre para Mostrar *
                                </label>
                                <input
                                    type="text"
                                    id="display_name"
                                    name="display_name"
                                    value="{{ old('display_name') }}"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('display_name') border-red-500 @enderror"
                                    placeholder="Ej: Crear Usuarios"
                                >
                                @error('display_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Module -->
                            <div class="mb-6">
                                <label for="module" class="block text-sm font-medium text-gray-700 mb-2">
                                    Módulo *
                                </label>
                                <input
                                    type="text"
                                    id="module"
                                    name="module"
                                    value="{{ old('module') }}"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('module') border-red-500 @enderror"
                                    placeholder="Ej: users"
                                >
                                @error('module')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Action -->
                            <div class="mb-6">
                                <label for="action" class="block text-sm font-medium text-gray-700 mb-2">
                                    Acción *
                                </label>
                                <input
                                    type="text"
                                    id="action"
                                    name="action"
                                    value="{{ old('action') }}"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('action') border-red-500 @enderror"
                                    placeholder="Ej: create"
                                >
                                @error('action')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-6">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                    Descripción
                                </label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    placeholder="Descripción del permiso..."
                                >{{ old('description') }}</textarea>
                            </div>

                            <!-- Active -->
                            <div class="mb-6">
                                <label class="flex items-center space-x-3">
                                    <input
                                        type="checkbox"
                                        name="active"
                                        value="1"
                                        {{ old('active', true) ? 'checked' : '' }}
                                        class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                                    >
                                    <span class="text-sm font-medium text-gray-700">Permiso activo</span>
                                </label>
                            </div>

                            <!-- Buttons -->
                            <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                                <a href="{{ route('permissions.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">
                                    Cancelar
                                </a>
                                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                                    Crear Permiso
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
