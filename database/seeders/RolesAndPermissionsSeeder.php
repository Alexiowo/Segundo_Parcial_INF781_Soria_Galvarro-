<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        // ======================
        // WEB
        // ======================

        $webPermissions = [

            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'registrar movimiento',
            'aprobar movimiento',
            'gestionar roles'

        ];

        foreach ($webPermissions as $permission) {

            Permission::create([

                'name' => $permission,

                'guard_name' => 'web'

            ]);
        }

        // ======================
        // API
        // ======================

        $apiPermissions = [

            'ver productos',
            'confirmar entrega'

        ];

        foreach ($apiPermissions as $permission) {

            Permission::create([

                'name' => $permission,

                'guard_name' => 'api'

            ]);
        }

        // ======================
        // ROLES WEB
        // ======================

        $admin = Role::create([

            'name' => 'admin',

            'guard_name' => 'web'

        ]);

        $supervisor = Role::create([

            'name' => 'supervisor',

            'guard_name' => 'web'

        ]);

        $almacenista = Role::create([

            'name' => 'almacenista',

            'guard_name' => 'web'

        ]);

        // ======================
        // ROLE API
        // ======================

        $repartidor = Role::create([

            'name' => 'repartidor',

            'guard_name' => 'api'

        ]);

        // ======================
        // ASIGNAR PERMISOS
        // ======================

        $admin->givePermissionTo(
            Permission::where('guard_name', 'web')->get()
        );

        $supervisor->givePermissionTo([

            'ver productos',
            'editar productos',
            'registrar movimiento',
            'aprobar movimiento'

        ]);

        $almacenista->givePermissionTo([

            'ver productos',
            'registrar movimiento' 

        ]);

        $repartidor->givePermissionTo([

            Permission::where('name', 'ver productos')
                ->where('guard_name', 'api')
                ->first(),

            Permission::where('name', 'confirmar entrega')
                ->where('guard_name', 'api')
                ->first(),
        ]);
    }
}