<?php

namespace App\Modulos\Asociaciones\Actions;

use App\Modulos\Asociaciones\Models\Asociacion;
use App\Modulos\Usuarios\Models\User;
use Illuminate\Support\Facades\Auth;

class UpdateSolicitudAction
{
    /**
     * Acepta, pausa o expulsa a un miembro de la asociación.
     */
    public function execute(Asociacion $asociacion, User $user, string $accion): string
    {
        if ($accion === 'denegar') {
            // "Quiero que se quiten y si quiere unirse vuelva a mandar"
            if ($user->id === Auth::id()) {
                return __('No te puedes expulsar.');
            }
            $asociacion->usuarios()->detach($user->id);
            return __('Usuario rechazado o expulsado de la asociación.');
        }
        if ($accion === 'hacer_manager') {
            // Actualizamos la tabla pivote para darle la estrellita de jefe
            $asociacion->usuarios()->updateExistingPivot($user->id, [
                'is_manager' => true,
                'can_reserve' => true // Asumimos que si es manager también puede reservar
            ]);

            return __('Usuario ascendido a responsable correctamente.');
        }

        if ($accion === 'quitar_manager') {
            if ($user->id === Auth::id()) {
                return __('No te puedes quitar el rol de responsable a ti mismo.');
            }
            // Actualizamos la tabla pivote para quitarle la estrellita de jefe
            $asociacion->usuarios()->updateExistingPivot($user->id, [
                'is_manager' => false,
                'can_reserve' => false // Asumimos que si no es manager tampoco puede reservar
            ]);

            return __('Usuario descendido de responsable correctamente.');
        }


        // Aceptar (2) o Dejar en Pendiente (1)
        $estado_id = $accion === 'aceptar' ? 2 : 1;

        $asociacion->usuarios()->updateExistingPivot($user->id, [
            'estado_id'      => $estado_id,
            'aprobada_por'   => Auth::id(),
            'fecha_resuelta' => now(),
        ]);

        return __('Estado del usuario actualizado correctamente.');
    }
}
