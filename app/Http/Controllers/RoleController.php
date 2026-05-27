<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use Spatie\Permission\PermissionRegistrar;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RoleController extends Controller implements HasMiddleware

{
    public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:gestionar roles',
                only: [
                    'index',
                    'create',
                    'store',
                    'edit',
                    'update',
                    'destroy',
                    'show'
                ]
            ),

        ];
    }

    // LISTAR
    public function index()
    {
        $roles = Role::where(
            'guard_name',
            'web'
        )->get();

        return view(
            'roles.index',
            compact('roles')
        );
    }

    // FORM CREAR
    public function create()
    {
        $permissions = Permission::all();

        return view(
            'roles.create',
            compact('permissions')
        );
    }

    // GUARDAR
    public function store(Request $request)
    {

        $role = Role::create([

            'name' => $request->name,

            'guard_name' => 'web'

        ]);

        // ASIGNAR PERMISOS
        if ($request->permissions) {

            $role->syncPermissions(
                $request->permissions
            );
        }

        // LIMPIAR CACHE
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        return redirect('/roles');
    }

    // EDITAR
    public function edit(Role $role)
    {
        $permissions = Permission::all();

        return view(
            'roles.edit',
            compact('role', 'permissions')
        );
    }

    // ACTUALIZAR
    public function update(
        Request $request,
        Role $role
    ) {

        $role->update([
            'name' => $request->name
        ]);

        $role->syncPermissions(
            $request->permissions ?? []
        );

        // LIMPIAR CACHE
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        return redirect('/roles');
    }

    // ELIMINAR
    public function destroy(Role $role)
    {

        // NO ELIMINAR ADMIN
        if ($role->name === 'admin') {

            return back()->with(
                'error',
                'No se puede eliminar admin'
            );
        }

        $role->delete();

        // LIMPIAR CACHE
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        return redirect('/roles');
    }
    public function show(Role $role)
    {
        return view(
            'roles.show',
            compact('role')
        );
    }
}