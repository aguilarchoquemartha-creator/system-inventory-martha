<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg flex flex-col transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">
    <!-- Logo -->
    <div class="p-4 lg:p-6 border-b flex items-center justify-between">
        <a href="{{ route('dashboard') }}">
            <img src="{{ asset('logo-1.svg') }}" alt="Logo" class="h-8 lg:h-auto w-auto">
        </a>
        <button id="closeSidebar" class="lg:hidden p-2 rounded-md text-gray-500 hover:text-gray-700">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    
    <!-- Navigation -->
    <nav class="flex-1 p-2 lg:p-4 space-y-1 lg:space-y-2 overflow-y-auto">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
            <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="truncate">Inicio</span>
        </a>
        
        <a href="{{ route('sales.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('sales.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
            <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span class="truncate">Ventas</span>
        </a>
        
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('purchases.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('purchases.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
            <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <span class="truncate">Compras</span>
        </a>
        @endif
        
        <a href="{{ route('products.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
            <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <span class="truncate">Inventario</span>
        </a>
        
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('categories.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
            <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <span class="truncate">Categorías</span>
        </a>
        
        <a href="{{ route('suppliers.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('suppliers.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
            <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span class="truncate">Proveedores</span>
        </a>
        @endif
        
        <a href="{{ route('customers.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('customers.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
            <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span class="truncate">Clientes</span>
        </a>
        
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('reports.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('reports.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
            <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="truncate">Reportes</span>
        </a>

        <a href="{{ route('provider-utility-reports.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('provider-utility-reports.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
            <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="truncate">Utilidades</span>
        </a>
        @endif
        
        <a href="{{ route('invoices.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('invoices.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
            <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span class="truncate">Facturas</span>
        </a>
        
        @if(auth()->user()->role === 'admin')
        <div class="pt-2 lg:pt-4 mt-2 lg:mt-4 border-t border-gray-200">
            <p class="px-3 lg:px-4 text-xs font-semibold text-gray-400 uppercase mb-2">Inventario</p>
            <a href="{{ route('units.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('units.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
                <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                <span class="truncate">Unidades</span>
            </a>
            <a href="{{ route('payment-method-providers.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('payment-method-providers.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
                <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <span class="truncate">Métodos de Pago</span>
            </a>
        </div>
        
        <div class="pt-2 lg:pt-4 mt-2 lg:mt-4 border-t border-gray-200">
            <p class="px-3 lg:px-4 text-xs font-semibold text-gray-400 uppercase mb-2">Administración</p>
            <a href="{{ route('payment-methods.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('payment-methods.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
                <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <span class="truncate">Métodos de Pago</span>
            </a>
            <a href="{{ route('audit.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('audit.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
                <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="truncate">Auditoría</span>
            </a>
            <a href="{{ route('users.index') }}" class="flex items-center space-x-3 px-3 lg:px-4 py-2 lg:py-3 {{ request()->routeIs('users.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg font-medium transition text-sm lg:text-base">
                <svg class="h-4 w-4 lg:h-5 lg:w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span class="truncate">Usuarios</span>
            </a>
        </div>
        @endif
    </nav>
    
    <!-- User Section -->
    <div class="p-3 lg:p-4 border-t">
        <div class="flex items-center space-x-3 mb-3">
            <div class="h-8 w-8 lg:h-10 lg:w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm lg:text-lg flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs lg:text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full px-3 lg:px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-xs lg:text-sm font-medium flex items-center justify-center space-x-2">
                <svg class="h-3 w-3 lg:h-4 lg:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </div>
</aside>

<!-- Mobile overlay -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>

<!-- Mobile menu button -->
<button id="openSidebar" class="fixed top-4 left-4 z-30 lg:hidden p-2 bg-white rounded-md shadow-md text-gray-700 hover:text-gray-900">
    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
</button>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const openBtn = document.getElementById('openSidebar');
    const closeBtn = document.getElementById('closeSidebar');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }

    openBtn.addEventListener('click', openSidebar);
    closeBtn.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);
});
</script>
