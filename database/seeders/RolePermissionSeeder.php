<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get admin user (first admin user or create one if doesn't exist)
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            // Create admin user if it doesn't exist
            $admin = User::create([
                'name' => 'Administrador',
                'email' => 'admin@tiendamartha.com',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }

        // Get all permissions
        $permissions = Permission::all();

        // Assign all permissions to admin role
        foreach ($permissions as $permission) {
            RolePermission::create([
                'role_id' => $admin->id,
                'permission_id' => $permission->id,
                'allowed' => true,
            ]);
        }
    }
}
