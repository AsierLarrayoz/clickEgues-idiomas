<?php

namespace App\Modulos\Asociaciones\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Asociaciones\Models\Asociacion;
use App\Modulos\Usuarios\Models\User;
use App\Modulos\Asociaciones\Requests\{StoreAsociacionRequest, UpdateAsociacionRequest};
use App\Modulos\Asociaciones\Actions\{CreateAsociacionAction, UpdateSolicitudAction};
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\View\View;

class ConfiguracionAsociacionesController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Verificación de acceso base
        if (!$user->hasRole('super-admin') && !$user->can('gestionar asociaciones') && $user->asociacionesAdministradas()->count() === 0) {
            abort(403);
        }

        // Query directa según el rol (sin Scopes, como pediste)
        $query = Asociacion::with(['usuarios' => fn($q) => $q->where('asociacion_user.is_manager', true)]);

        if (!$user->hasRole('super-admin') && !$user->can('gestionar asociaciones')) {
            $query->whereHas('usuarios', fn($q) => $q->where('user_id', $user->id)->where('asociacion_user.is_manager', true));
        }

        $asociaciones = $query->get();
        $ciudadanos = User::select('id', 'nombre', 'apellido_uno', 'email')->get();

        return view('admin.configuracion.asociaciones.index', compact('asociaciones', 'ciudadanos'));
    }

    public function store(StoreAsociacionRequest $request, CreateAsociacionAction $action): RedirectResponse
    {
        $action->execute($request->validated());
        return back()->with('success', __('Asociación creada y responsable asignado.'));
    }

    public function update(UpdateAsociacionRequest $request, Asociacion $asociacion): RedirectResponse
    {
        $asociacion->update($request->validated());
        $asociacion->is_active = $request->has('is_active');
        $asociacion->save();

        return back()->with('success', __('Asociación actualizada correctamente.'));
    }

    public function solicitudes(Asociacion $asociacion): View
    {
        // El permiso se valida por la lógica del controlador (o podrías moverlo a un Request)
        $this->authorizeAccess($asociacion);

        $miembros = $asociacion->usuarios()
            ->orderByPivot('estado_id', 'asc')
            ->get();

        return view('admin.configuracion.asociaciones.solicitudes', compact('asociacion', 'miembros'));
    }

    public function updateSolicitud(Request $request, Asociacion $asociacion, User $user, UpdateSolicitudAction $action): RedirectResponse
    {
        $this->authorizeAccess($asociacion);

        $request->validate([
            'accion' => 'required|in:aceptar,pendiente,denegar,hacer_manager,quitar_manager',
        ]);

        $mensaje = $action->execute($asociacion, $user, $request->accion);

        return back()->with('success', $mensaje);
    }

    public function destroy(Asociacion $asociacion): RedirectResponse
    {

        if (!auth()->user()->hasRole('super-admin')) {
            abort(403);
        }
        dd($asociacion->nombre);

        $asociacion->delete();
        return back()->with('success', __('Asociación eliminada correctamente.'));
    }

    /**
     * Helper privado para centralizar el "Portero de discoteca" sin usar Scopes
     */
    private function authorizeAccess(Asociacion $asociacion): void
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('super-admin') || $user->can('gestionar asociaciones');

        if (!$isAdmin && !$user->asociacionesAdministradas->contains($asociacion->id)) {
            abort(403, 'No tienes permiso sobre esta asociación.');
        }
    }
}
