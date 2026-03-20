<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission; // Importamos el modelo de permisos
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ConfiguracionUsuarioController extends Controller
{
    public function index()
    {
        // Cargamos roles y permisos directos para evitar consultas extra
        $usuarios = User::with(['roles', 'permissions'])->paginate(10);
        $roles = Role::all();
        $permisos = Permission::all();

        return view('admin.configuracion.usuarios.index', compact('usuarios', 'roles', 'permisos'));
    }

    public function updateAccess(Request $request, User $usuario)
    {
        $request->validate([
            'role' => 'required|exists:roles,name',
            'permisos' => 'nullable|array',
            'permisos.*' => 'exists:permissions,name'
        ]);

        // PROTECCIÓN: No permitas que el usuario logueado se quite el rol de super-admin a sí mismo
        if (auth()->id() === $usuario->id && $usuario->hasRole('super-admin') && $request->role !== 'super-admin') {
            return back()->with('error', __('No puedes cambiarte el rol a ti mismo para no perder el acceso.'));
        }

        // 1. Sincronizar Rol
        $usuario->syncRoles([$request->role]);

        // 2. Sincronizar Permisos Individuales
        $usuario->syncPermissions($request->permisos ?? []);

        return back()->with('success', __('Accesos actualizados correctamente.'));
    }
}
