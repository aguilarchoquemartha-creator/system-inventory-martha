<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de Auditoría</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm">
                <div class="px-8 py-6">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('audit.index') }}" class="text-gray-600 hover:text-gray-900">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Detalles de Auditoría</h1>
                            <p class="text-gray-600 mt-1">{{ $audit->description }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-8">
                <div class="max-w-4xl mx-auto">
                    <!-- Audit Information -->
                    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Información General</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha y Hora</label>
                                <p class="text-sm text-gray-900">{{ $audit->created_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
                                <p class="text-sm text-gray-900">{{ $audit->user->name ?? 'Sistema' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Acción</label>
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                                    {{ ucfirst($audit->action) }}
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tabla</label>
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                    {{ ucfirst(str_replace('_', ' ', $audit->table_name)) }}
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ID del Registro</label>
                                <p class="text-sm text-gray-900">#{{ $audit->record_id }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Dirección IP</label>
                                <p class="text-sm text-gray-900">{{ $audit->ip_address ?? 'N/A' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">URL</label>
                                <p class="text-sm text-gray-900 break-all">{{ $audit->url ?? 'N/A' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Método HTTP</label>
                                <p class="text-sm text-gray-900">{{ $audit->method ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Changes -->
                    @if($audit->hasRecordedChanges())
                        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Cambios Realizados</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Campo</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Valor Anterior</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Valor Nuevo</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($audit->changes as $field => $change)
                                            <tr>
                                                <td class="px-4 py-2 text-sm font-medium text-gray-900">
                                                    {{ ucfirst(str_replace('_', ' ', $field)) }}
                                                </td>
                                                <td class="px-4 py-2 text-sm text-gray-500">
                                                    @if(is_array($change['old']))
                                                        {{ json_encode($change['old']) }}
                                                    @else
                                                        {{ $change['old'] ?? 'N/A' }}
                                                    @endif
                                                </td>
                                                <td class="px-4 py-2 text-sm text-gray-900">
                                                    @if(is_array($change['new']))
                                                        {{ json_encode($change['new']) }}
                                                    @else
                                                        {{ $change['new'] ?? 'N/A' }}
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Old Values (for create/delete actions) -->
                    @if($audit->action === 'create' && $audit->new_values)
                        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Datos Creados</h3>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <pre class="text-sm text-gray-800 overflow-x-auto">{{ json_encode($audit->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        </div>
                    @endif

                    @if($audit->action === 'delete' && $audit->old_values)
                        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Datos Eliminados</h3>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <pre class="text-sm text-gray-800 overflow-x-auto">{{ json_encode($audit->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        </div>
                    @endif

                    <!-- User Agent -->
                    @if($audit->user_agent)
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Información del Navegador</h3>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <p class="text-sm text-gray-800 break-all">{{ $audit->user_agent }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Back Button -->
                    <div class="mt-6">
                        <a href="{{ route('audit.index') }}" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium inline-flex items-center space-x-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>Volver a Auditoría</span>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
