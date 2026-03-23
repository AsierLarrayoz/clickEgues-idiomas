<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Modulos\Procesos\Models\{ProcesoParticipacion, OpcionProceso};
use App\Modulos\Zonas\Models\Zona;
use App\Modulos\Incidencias\Models\Incidencia;
use App\Modulos\Reservas\Models\Espacio;
use App\Modulos\Reservas\Models\BloqueoEspacio;
use App\Modulos\Departamentos\Models\Departamento;
use App\Modulos\Asociaciones\Models\{Asociacion};
use App\Modulos\Procesos\Models\{ParticipanteProceso};


class TraduccionesController extends Controller
{
    public function index()
    {
        $pendientes = collect();

        $idiomasSoportados = ['es', 'eu'];

        $modelos = [
            'Espacio' => Espacio::class,
            'Departamento' => Departamento::class,
            'Proceso Participativo' => ProcesoParticipacion::class,
            'Zonas' => Zona::class,
            'Bloqueos' => BloqueoEspacio::class,
            'Incidencia' => Incidencia::class,
            'Asociacion' => Asociacion::class,
            'Participante Proceso' => ParticipanteProceso::class,
            'Opcion Proceso' => OpcionProceso::class,
        ];

        foreach ($modelos as $nombreModulo => $claseModelo) {
            $registros = $claseModelo::all();

            foreach ($registros as $registro) {

                // Usamos el método oficial de Spatie si existe, o un array vacío si falla algo.
                $camposTraducibles = method_exists($registro, 'getTranslatableAttributes')
                    ? $registro->getTranslatableAttributes()
                    : ($registro->translatable ?? []);

                // Recorremos los campos traducibles seguros
                foreach ($camposTraducibles as $campo) {
                    $traducciones = $registro->getTranslations($campo); // Crudo

                    // Comprobamos cada uno de los idiomas soportados
                    foreach ($idiomasSoportados as $idiomaObjetivo) {

                        // Si este campo está vacío en este idioma...
                        if (empty($traducciones[$idiomaObjetivo])) {

                            // ...Buscamos si hay algún OTRO idioma rellenado para usarlo de pista
                            $textoReferencia = '';
                            $idiomaReferencia = '';

                            foreach ($idiomasSoportados as $idiomaRef) {
                                if ($idiomaRef !== $idiomaObjetivo && !empty($traducciones[$idiomaRef])) {
                                    $textoReferencia = $traducciones[$idiomaRef];
                                    $idiomaReferencia = strtoupper($idiomaRef);
                                    break; // Encontramos referencia, paramos de buscar
                                }
                            }

                            // Si encontramos un texto de referencia, significa que está a medias. Lo metemos a la lista.
                            if (!empty($textoReferencia)) {
                                $pendientes->push([
                                    'id_html'          => class_basename($claseModelo) . '_' . $registro->id . '_' . $campo . '_' . $idiomaObjetivo,
                                    'modelo_clase'     => $claseModelo,
                                    'modelo_id'        => $registro->id,
                                    'modulo'           => $nombreModulo,
                                    'campo'            => ucfirst($campo),
                                    'idioma_falta'     => strtoupper($idiomaObjetivo), // Ej: 'EU' o 'ES'
                                    'idioma_falta_cod' => $idiomaObjetivo,             // Ej: 'eu' o 'es'
                                    'texto_origen'     => $textoReferencia,
                                    'idioma_origen'    => $idiomaReferencia,           // Ej: 'ES' o 'EU'
                                ]);
                            }
                        }
                    }
                }
            }
        }

        return view('admin.traducciones.index', compact('pendientes'));
    }

    public function guardarAjax(Request $request)
    {
        try {
            $clase = $request->modelo_clase;
            $registro = $clase::findOrFail($request->modelo_id);

            // MAGIA: Ahora guardamos dinámicamente en el idioma que tocaba ($request->idioma)
            $registro->setTranslation($request->campo, $request->idioma, $request->traduccion);
            $registro->save();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
