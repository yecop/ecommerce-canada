<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar la caché de permisos de Spatie antes de sembrar
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Crear Roles
        $adminRole = Role::create(['name' => 'Admin']);
        $userRole = Role::create(['name' => 'User']);

        // 2. Crear tu usuario administrador
        $admin = User::create([
            'name' => 'Omar Admin',
            'email' => 'yecop123a@gmail.com',
            'password' => Hash::make('hyevgm:_ius9836'), 
        ]);

        // 3. Asignar el rol al usuario
        $admin->assignRole($adminRole);
    }
}