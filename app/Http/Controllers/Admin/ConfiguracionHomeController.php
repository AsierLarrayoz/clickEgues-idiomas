<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CajasHome;
use App\Actions\Contenidos\UpdateHomeBoxesAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConfiguracionHomeController extends Controller
{
    /**
     * Muestra el panel para organizar las cajas de la Home.
     */
    public function index()
    {
        // Traemos todas las cajas (activas e inactivas) para que el admin pueda gestionarlas
        $cajas = CajasHome::orderBy('orden', 'asc')->get();

        return view('admin.configuracion.home.index', compact('cajas'));
    }

    /**
     * Procesa los cambios de orden y visibilidad enviados desde la vista.
     */
    public function update(Request $request, UpdateHomeBoxesAction $action)
    {
        // 1. Validación estricta de la estructura del formulario
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:cajas_home,id',
            'items.*.orden' => 'required|integer|min:0',
            // El checkbox is_active solo viaja si está marcado
        ]);

        try {
            // 2. Delegamos la lógica pesada a la Action
            $action->execute($request->all());

            // 3. Feedback al usuario (bilingüe)
            return redirect()
                ->route('admin.configuracion.home.index')
                ->with('success', __('Configuración de la pantalla de inicio actualizada correctamente.'));
        } catch (\Exception $e) {
            // Logueamos el error para el desarrollador si algo falla gravemente

            return back()
                ->with('error', __('Hubo un problema al guardar los cambios. Inténtalo de nuevo.'))
                ->withInput();
        }
    }
}
