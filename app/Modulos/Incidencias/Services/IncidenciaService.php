<?php

namespace App\Modulos\Incidencias\Services;

use App\Modulos\Zonas\Models\Zona;
use App\Modulos\Incidencias\Models\Incidencia;

class IncidenciaService
{
    /**
     * Detecta en qué zona geográfica cae un punto Lat/Lng.
     */
    public function determinarZona(float $lat, float $lng)
    {
        $puntoEspacial = "POINT({$lng} {$lat})";

        $zona = Zona::whereRaw("ST_Contains(poligono, ST_GeomFromText(?, 4326))", [$puntoEspacial])
            ->where('is_active', true)
            ->first();

        return $zona ? $zona->id : null;
    }

    /**
     * Genera un código único para la incidencia (ej: INC-2026-0001).
     */
    public function generarCodigo(): string
    {
        $year = date('Y');
        $ultimoId = Incidencia::whereYear('created_at', $year)->count() + 1;

        return 'INC-' . $year . '-' . str_pad($ultimoId, 4, '0', STR_PAD_LEFT);
    }
}
