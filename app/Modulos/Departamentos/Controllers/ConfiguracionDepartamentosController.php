<?php

namespace App\Modulos\Departamentos\Controllers;

use App\Modulos\Departamentos\Models\Departamento;
use App\Http\Controllers\Controller;
use App\Modulos\Usuarios\Models\User;
use App\Modulos\Departamentos\Requests\{StoreDepartamentoRequest, UpdateDepartamentoRequest};
use App\Modulos\Departamentos\Actions\CreateDepartamentoAction;
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\View\View;

class ConfiguracionDepartamentosController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Verificación de acceso base
        if (!$user->hasRole('super-admin') && $user->departamentosAdministrados()->count() === 0) {
            abort(403);
        }

        // Consulta directa sin scopes
        if ($user->hasRole('super-admin')) {
            $departamentos = Departamento::with('responsables')->get();
        } else {
            $departamentos = $user->departamentosAdministrados()->with('responsables')->get();
        }

        $usuarios = User::select('id', 'nombre', 'apellido_uno')->get();
        $idiomas = ['es' => 'Castellano', 'eu' => 'Euskera'];

        return view('admin.configuracion.departamentos.index', compact('departamentos', 'usuarios', 'idiomas'));
    }

    public function store(StoreDepartamentoRequest $request, CreateDepartamentoAction $action): RedirectResponse
    {
        $action->execute($request->validated());
        return back()->with('success', __('Departamento creado correctamente.'));
    }

    public function update(UpdateDepartamentoRequest $request, Departamento $departamento): RedirectResponse
    {
        $departamento->update($request->validated());
        return back()->with('success', __('Departamento actualizado correctamente.'));
    }

    public function destroy(Departamento $departamento): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);
        $departamento->delete();
        return back()->with('success', __('Departamento eliminado.'));
    }

    public function añadirTrabajador(Request $request, Departamento $departamento): RedirectResponse
    {
        $this->authorizeManager($departamento);

        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'is_manager' => 'required|boolean',
        ]);

        $departamento->trabajadores()->syncWithoutDetaching([
            $request->user_id => [
                'is_manager' => $request->is_manager,
                'updated_at' => now(),
            ]
        ]);

        return back()->with('success', __('Miembro gestionado correctamente.'));
    }

    public function eliminarTrabajador(Departamento $departamento, int $userId): RedirectResponse
    {
        $this->authorizeManager($departamento);

        $departamento->trabajadores()->detach($userId);

        return back()->with('success', __('Usuario retirado del departamento.'));
    }

    /**
     * Helper privado de autorización sin Scopes
     */
    private function authorizeManager(Departamento $departamento): void
    {
        $user = auth()->user();
        if ($user->hasRole('super-admin')) return;

        $esManager = $departamento->responsables()->where('user_id', $user->id)->exists();
        abort_unless($esManager, 403);
    }
}
