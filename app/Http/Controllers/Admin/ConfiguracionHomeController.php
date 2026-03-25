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

        return view('admin.home.index', compact('cajas'));
    }
}
