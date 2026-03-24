<?php

namespace App\Modulos\Usuarios\Controllers;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class RolePermisoController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('admin.configuracion.usuarios.roles_index', compact('roles', 'permissions'));
    }

    public function storeRole(Request $request)
    {
        $request->validate(['name' => 'required|unique:roles,name']);
        Role::create(['name' => $request->name, 'guard_name' => 'web']);
        return back()->with('success', __('Rol creado.'));
    }

    /*public function storePermission(Request $request)
    {
        $request->validate(['name' => 'required|unique:permissions,name']);
        Permission::create(['name' => $request->name, 'guard_name' => 'web']);
        return back()->with('success', __('Permiso creado.'));
    }*/

    public function syncPermissions(Request $request, Role $role)
    {
        // Asigna un grupo de permisos a un rol de golpe
        $role->syncPermissions($request->permissions);
        return back()->with('success', __('Permisos del rol actualizados.'));
    }
}
