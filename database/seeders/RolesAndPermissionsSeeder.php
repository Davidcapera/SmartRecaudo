<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        $permissions = [
            // Contratos
            'ver_contratos',
            'crear_contratos',
            'editar_contratos',
            'aprobar_contratos',
            'rechazar_contratos',
            
            // Actividades
            'ver_actividades',
            'crear_actividades',
            'editar_actividades',
            'completar_actividades',
            'aprobar_actividades',
            'rechazar_actividades',
            
            // Cuentas de Cobro
            'ver_cuentas_cobro',
            'crear_cuentas_cobro',
            'aprobar_cuentas_cobro',
            'rechazar_cuentas_cobro',
            
            // Órdenes de Pago
            'ver_ordenes_pago',
            'crear_ordenes_pago',
            'aprobar_ordenes_pago',
            'validar_fondos',
            
            // Pagos
            'ver_pagos',
            'realizar_pagos',
            
            // Cuentas por Pagar
            'ver_cuentas_por_pagar',
            'crear_cuentas_por_pagar',
            'gestionar_cuentas_por_pagar',
            
            // Reportes
            'ver_reportes',
            'exportar_reportes',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear roles y asignar permisos

        // ROL: CONTRATISTA
        $contratista = Role::create(['name' => 'contratista']);
        $contratista->givePermissionTo([
            'ver_contratos',
            'crear_contratos',
            'ver_actividades',
            'completar_actividades',
            'ver_cuentas_cobro',
            'crear_cuentas_cobro',
            'ver_cuentas_por_pagar',
            'ver_pagos',
        ]);

        // ROL: SUPERVISOR
        $supervisor = Role::create(['name' => 'supervisor']);
        $supervisor->givePermissionTo([
            'ver_contratos',
            'aprobar_contratos',
            'rechazar_contratos',
            'ver_actividades',
            'crear_actividades',
            'editar_actividades',
            'aprobar_actividades',
            'rechazar_actividades',
            'ver_cuentas_cobro',
            'aprobar_cuentas_cobro',
            'rechazar_cuentas_cobro',
            'ver_reportes',
        ]);

        // ROL: TESORERÍA
        $tesoreria = Role::create(['name' => 'tesoreria']);
        $tesoreria->givePermissionTo([
            'ver_cuentas_cobro',
            'ver_ordenes_pago',
            'crear_ordenes_pago',
            'validar_fondos',
            'ver_pagos',
            'realizar_pagos',
            'ver_cuentas_por_pagar',
            'crear_cuentas_por_pagar',
            'gestionar_cuentas_por_pagar',
            'ver_reportes',
            'exportar_reportes',
        ]);

        // ROL: ALCALDE
        $alcalde = Role::create(['name' => 'alcalde']);
        $alcalde->givePermissionTo([
            'ver_ordenes_pago',
            'aprobar_ordenes_pago',
            'ver_reportes',
            'exportar_reportes',
        ]);

        // ROL: ADMIN (Opcional - Acceso total)
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        // Crear usuarios de ejemplo (OPCIONAL - Solo para desarrollo)
        $this->crearUsuariosEjemplo();
    }

    private function crearUsuariosEjemplo()
    {
        // Usuario Contratista
        $contratista = User::create([
            'nombre' => 'Juan',
            'apellido' => 'Pérez',
            'email' => 'contratista@example.com',
            'password' => bcrypt('password123'),
            'activo' => true,
        ]);
        $contratista->assignRole('contratista');

        // Usuario Supervisor
        $supervisor = User::create([
            'nombre' => 'María',
            'apellido' => 'González',
            'email' => 'supervisor@example.com',
            'password' => bcrypt('password123'),
            'activo' => true,
        ]);
        $supervisor->assignRole('supervisor');

        // Usuario Tesorería
        $tesoreria = User::create([
            'nombre' => 'Carlos',
            'apellido' => 'Ramírez',
            'email' => 'tesoreria@example.com',
            'password' => bcrypt('password123'),
            'activo' => true,
        ]);
        $tesoreria->assignRole('tesoreria');

        // Usuario Alcalde
        $alcalde = User::create([
            'nombre' => 'Ana',
            'apellido' => 'Martínez',
            'email' => 'alcalde@example.com',
            'password' => bcrypt('password123'),
            'activo' => true,
        ]);
        $alcalde->assignRole('alcalde');

        // Usuario Admin
        $admin = User::create([
            'nombre' => 'Admin',
            'apellido' => 'Sistema',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'activo' => true,
        ]);
        $admin->assignRole('admin');

        $this->command->info('   Usuarios de ejemplo creados:');
        $this->command->info('   Contratista: contratista@example.com');
        $this->command->info('   Supervisor: supervisor@example.com');
        $this->command->info('   Tesorería: tesoreria@example.com');
        $this->command->info('   Alcalde: alcalde@example.com');
        $this->command->info('   Admin: admin@example.com');
        $this->command->info('   Password: password123');
    }
}