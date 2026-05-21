<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Permissions
        Permission::create([
            'name' => 'view products',
            'guard_name' => 'web'
        ]);

        Permission::create([
            'name' => 'create products',
            'guard_name' => 'web'
        ]);

        Permission::create([
            'name' => 'edit products',
            'guard_name' => 'web'
        ]);

        Permission::create([
            'name' => 'delete products',
            'guard_name' => 'web'
        ]);

        Permission::create([
            'name' => 'manage categories',
            'guard_name' => 'web'
        ]);

        Permission::create([
            'name' => 'manage users',
            'guard_name' => 'web'
        ]);

        // Roles
        $admin = Role::create([
            'name' => 'Admin',
            'guard_name' => 'web'
        ]);

        $manager = Role::create([
            'name' => 'Manager',
            'guard_name' => 'web'
        ]);

        $customer = Role::create([
            'name' => 'Customer',
            'guard_name' => 'web'
        ]);

        // Admin Permissions
        $admin->givePermissionTo(Permission::all());

        // Manager Permissions
        $manager->givePermissionTo([
            'view products',
            'create products',
            'edit products',
            'manage categories'
        ]);

        // Customer Permissions
        $customer->givePermissionTo([
            'view products'
        ]);
    }
}