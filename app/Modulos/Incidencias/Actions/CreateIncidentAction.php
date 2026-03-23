<?php

namespace App\Modulos\Incidencias\Actions;

use App\Modulos\Incidencias\Models\{Incidencia, EstadoIncidencia};
use App\Modulos\Incidencias\Services\IncidenciaService;
use Illuminate\Support\Facades\{DB, Auth, App};

class CreateIncidentAction
{
    protected $service;

    public function __construct(IncidenciaService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): Incidencia
    {
        return DB::transaction(function () use ($data) {

            // 1. Verificación de integridad del sistema
            $estadoInicial = EstadoIncidencia::where('is_initial', true)->first()
                ?? throw new \Exception(__('No hay un estado inicial configurado para incidencias.'));

            // 2. Lógica de negocio externa (Service)
            $zonaId = $this->service->determinarZona((float)$data['latitude'], (float)$data['longitude']);
            $codigo = $this->service->generarCodigo();

            // 3. Creación del objeto e inserción de datos masiva
            $incidencia = new Incidencia();
            $incidencia->fill([
                'codigo'             => $codigo,
                'user_id'            => Auth::id(),
                'categoria_id'       => $data['categoria_id'],
                'zona_id'            => $zonaId,
                'estado_id'          => $estadoInicial->id,
                'latitude'           => $data['latitude'],
                'longitude'          => $data['longitude'],
                'detalles_direccion' => $data['detalles_direccion'] ?? null,
            ]);

            // 4. Traducciones (Spatie Translatable)
            $locale = App::getLocale();
            $incidencia->setTranslation('titulo', $locale, $data['titulo']);
            $incidencia->setTranslation('descripcion', $locale, $data['descripcion'] ?? '');

            // 5. Dato Espacial (GIS) - Usando placeholders para mayor seguridad
            $incidencia->coordenadas = DB::raw("ST_GeomFromText('POINT(" . (float)$data['longitude'] . " " . (float)$data['latitude'] . ")', 4326)");

            $incidencia->save();

            // 6. Gestión de Fotos (Spatie Media Library)
            if (!empty($data['fotos'])) {
                foreach ($data['fotos'] as $foto) {
                    $incidencia->addMedia($foto)->toMediaCollection('incidencias_fotos');
                }
            }

            return $incidencia;
        });
    }
}
