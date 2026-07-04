<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        $permisos = [
            'ver proyecto',
            'crear proyecto',
            'editar proyecto',
            'eliminar proyecto',
            'gestionar miembros',
            'crear tarea',
            'asignar tarea',
            'comentar',
            'gestionar usuarios'
        ];

        foreach ($permisos as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        // Administrador (tiene todos los permisos)
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        // Líder de Proyecto
        $lider = Role::firstOrCreate(['name' => 'lider']);
        $lider->givePermissionTo([
            'crear proyecto',
            'editar proyecto',
            'eliminar proyecto',
            'gestionar miembros',
            'crear tarea',
            'asignar tarea',
            'comentar'
        ]);

        // Colaborador
        $colaborador = Role::firstOrCreate(['name' => 'colaborador']);
        $colaborador->givePermissionTo([
            'crear tarea',
            'comentar'
        ]);

        // ==========================================
        // INVITADO - PUEDE COMENTAR
        // ==========================================
        $invitado = Role::firstOrCreate(['name' => 'invitado']);
        $invitado->givePermissionTo([
            'comentar'  // <--- AGREGAR PERMISO PARA COMENTAR
        ]);
    }
}