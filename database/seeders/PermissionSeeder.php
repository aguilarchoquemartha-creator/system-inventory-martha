<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Dashboard permissions
            ['name' => 'dashboard.view', 'display_name' => 'Ver Dashboard', 'module' => 'dashboard', 'action' => 'view', 'description' => 'Ver el panel principal'],

            // User permissions
            ['name' => 'users.view', 'display_name' => 'Ver Usuarios', 'module' => 'users', 'action' => 'view', 'description' => 'Ver lista de usuarios'],
            ['name' => 'users.create', 'display_name' => 'Crear Usuarios', 'module' => 'users', 'action' => 'create', 'description' => 'Crear nuevos usuarios'],
            ['name' => 'users.edit', 'display_name' => 'Editar Usuarios', 'module' => 'users', 'action' => 'edit', 'description' => 'Editar usuarios existentes'],
            ['name' => 'users.delete', 'display_name' => 'Eliminar Usuarios', 'module' => 'users', 'action' => 'delete', 'description' => 'Eliminar usuarios'],

            // Products permissions
            ['name' => 'products.view', 'display_name' => 'Ver Productos', 'module' => 'products', 'action' => 'view', 'description' => 'Ver lista de productos'],
            ['name' => 'products.create', 'display_name' => 'Crear Productos', 'module' => 'products', 'action' => 'create', 'description' => 'Crear nuevos productos'],
            ['name' => 'products.edit', 'display_name' => 'Editar Productos', 'module' => 'products', 'action' => 'edit', 'description' => 'Editar productos existentes'],
            ['name' => 'products.delete', 'display_name' => 'Eliminar Productos', 'module' => 'products', 'action' => 'delete', 'description' => 'Eliminar productos'],

            // Categories permissions
            ['name' => 'categories.view', 'display_name' => 'Ver Categorías', 'module' => 'categories', 'action' => 'view', 'description' => 'Ver lista de categorías'],
            ['name' => 'categories.create', 'display_name' => 'Crear Categorías', 'module' => 'categories', 'action' => 'create', 'description' => 'Crear nuevas categorías'],
            ['name' => 'categories.edit', 'display_name' => 'Editar Categorías', 'module' => 'categories', 'action' => 'edit', 'description' => 'Editar categorías existentes'],
            ['name' => 'categories.delete', 'display_name' => 'Eliminar Categorías', 'module' => 'categories', 'action' => 'delete', 'description' => 'Eliminar categorías'],

            // Suppliers permissions
            ['name' => 'suppliers.view', 'display_name' => 'Ver Proveedores', 'module' => 'suppliers', 'action' => 'view', 'description' => 'Ver lista de proveedores'],
            ['name' => 'suppliers.create', 'display_name' => 'Crear Proveedores', 'module' => 'suppliers', 'action' => 'create', 'description' => 'Crear nuevos proveedores'],
            ['name' => 'suppliers.edit', 'display_name' => 'Editar Proveedores', 'module' => 'suppliers', 'action' => 'edit', 'description' => 'Editar proveedores existentes'],
            ['name' => 'suppliers.delete', 'display_name' => 'Eliminar Proveedores', 'module' => 'suppliers', 'action' => 'delete', 'description' => 'Eliminar proveedores'],

            // Customers permissions
            ['name' => 'customers.view', 'display_name' => 'Ver Clientes', 'module' => 'customers', 'action' => 'view', 'description' => 'Ver lista de clientes'],
            ['name' => 'customers.create', 'display_name' => 'Crear Clientes', 'module' => 'customers', 'action' => 'create', 'description' => 'Crear nuevos clientes'],
            ['name' => 'customers.edit', 'display_name' => 'Editar Clientes', 'module' => 'customers', 'action' => 'edit', 'description' => 'Editar clientes existentes'],
            ['name' => 'customers.delete', 'display_name' => 'Eliminar Clientes', 'module' => 'customers', 'action' => 'delete', 'description' => 'Eliminar clientes'],

            // Sales permissions
            ['name' => 'sales.view', 'display_name' => 'Ver Ventas', 'module' => 'sales', 'action' => 'view', 'description' => 'Ver lista de ventas'],
            ['name' => 'sales.create', 'display_name' => 'Crear Ventas', 'module' => 'sales', 'action' => 'create', 'description' => 'Crear nuevas ventas'],
            ['name' => 'sales.edit', 'display_name' => 'Editar Ventas', 'module' => 'sales', 'action' => 'edit', 'description' => 'Editar ventas existentes'],
            ['name' => 'sales.delete', 'display_name' => 'Eliminar Ventas', 'module' => 'sales', 'action' => 'delete', 'description' => 'Eliminar ventas'],
            ['name' => 'sales.print', 'display_name' => 'Imprimir Ventas', 'module' => 'sales', 'action' => 'print', 'description' => 'Imprimir recibos de ventas'],

            // Purchases permissions
            ['name' => 'purchases.view', 'display_name' => 'Ver Compras', 'module' => 'purchases', 'action' => 'view', 'description' => 'Ver lista de compras'],
            ['name' => 'purchases.create', 'display_name' => 'Crear Compras', 'module' => 'purchases', 'action' => 'create', 'description' => 'Crear nuevas compras'],
            ['name' => 'purchases.edit', 'display_name' => 'Editar Compras', 'module' => 'purchases', 'action' => 'edit', 'description' => 'Editar compras existentes'],
            ['name' => 'purchases.delete', 'display_name' => 'Eliminar Compras', 'module' => 'purchases', 'action' => 'delete', 'description' => 'Eliminar compras'],

            // Invoices permissions
            ['name' => 'invoices.view', 'display_name' => 'Ver Facturas', 'module' => 'invoices', 'action' => 'view', 'description' => 'Ver lista de facturas'],
            ['name' => 'invoices.create', 'display_name' => 'Crear Facturas', 'module' => 'invoices', 'action' => 'create', 'description' => 'Crear nuevas facturas'],
            ['name' => 'invoices.edit', 'display_name' => 'Editar Facturas', 'module' => 'invoices', 'action' => 'edit', 'description' => 'Editar facturas existentes'],
            ['name' => 'invoices.delete', 'display_name' => 'Eliminar Facturas', 'module' => 'invoices', 'action' => 'delete', 'description' => 'Eliminar facturas'],
            ['name' => 'invoices.print', 'display_name' => 'Imprimir Facturas', 'module' => 'invoices', 'action' => 'print', 'description' => 'Imprimir facturas'],

            // Reports permissions
            ['name' => 'reports.view', 'display_name' => 'Ver Reportes', 'module' => 'reports', 'action' => 'view', 'description' => 'Ver reportes del sistema'],
            ['name' => 'reports.utility', 'display_name' => 'Ver Utilidades', 'module' => 'reports', 'action' => 'utility', 'description' => 'Ver reportes de utilidades'],

            // Units permissions
            ['name' => 'units.view', 'display_name' => 'Ver Unidades', 'module' => 'units', 'action' => 'view', 'description' => 'Ver lista de unidades'],
            ['name' => 'units.create', 'display_name' => 'Crear Unidades', 'module' => 'units', 'action' => 'create', 'description' => 'Crear nuevas unidades'],
            ['name' => 'units.edit', 'display_name' => 'Editar Unidades', 'module' => 'units', 'action' => 'edit', 'description' => 'Editar unidades existentes'],
            ['name' => 'units.delete', 'display_name' => 'Eliminar Unidades', 'module' => 'units', 'action' => 'delete', 'description' => 'Eliminar unidades'],

            // Payment Method Providers permissions
            ['name' => 'payment_method_providers.view', 'display_name' => 'Ver Métodos de Pago', 'module' => 'payment_method_providers', 'action' => 'view', 'description' => 'Ver lista de métodos de pago'],
            ['name' => 'payment_method_providers.create', 'display_name' => 'Crear Métodos de Pago', 'module' => 'payment_method_providers', 'action' => 'create', 'description' => 'Crear nuevos métodos de pago'],
            ['name' => 'payment_method_providers.edit', 'display_name' => 'Editar Métodos de Pago', 'module' => 'payment_method_providers', 'action' => 'edit', 'description' => 'Editar métodos de pago existentes'],
            ['name' => 'payment_method_providers.delete', 'display_name' => 'Eliminar Métodos de Pago', 'module' => 'payment_method_providers', 'action' => 'delete', 'description' => 'Eliminar métodos de pago'],

            // System permissions
            ['name' => 'audit.view', 'display_name' => 'Ver Auditoría', 'module' => 'audit', 'action' => 'view', 'description' => 'Ver registro de auditoría'],
            ['name' => 'system.settings', 'display_name' => 'Configuración del Sistema', 'module' => 'system', 'action' => 'settings', 'description' => 'Acceso a configuración del sistema'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }
}
