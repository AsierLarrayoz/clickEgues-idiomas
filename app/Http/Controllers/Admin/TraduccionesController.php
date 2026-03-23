<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TraduccionesController extends Controller
{
    public function index()
    {
        $pendientes = collect();

        // Define aquí los idiomas de tu plataforma
        $idiomasSoportados = ['es', 'eu'];

        // 1. DICCIONARIO DE MODELOS
        $modelos = [
            'Espacio' => \App\Models\Espacio::class,
            'Departamento' => \App\Models\Departamento::class,
            'Proceso Participativo' => \App\Models\ProcesoParticipacion::class,
            'Zonas' => \App\Models\Zona::class,
            'Bloqueos' => \App\Models\BloqueoEspacio::class,
            'Incidencia' => \App\Models\Incidencia::class,
            'Asociacion' => \App\Models\Asociacion::class,
            'Participante Proceso' => \App\Models\ParticipanteProceso::class,
            'Opcion Proceso' => \App\Models\OpcionProceso::class,
        ];

        // 2. BUSCADOR BIDIRECCIONAL
        foreach ($modelos as $nombreModulo => $claseModelo) {
            $registros = $claseModelo::all();

            foreach ($registros as $registro) {

                // 💡 EL SALVAVIDAS: 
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
