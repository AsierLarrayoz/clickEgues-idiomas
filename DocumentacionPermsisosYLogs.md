Esta es la documentación técnica detallada de los dos sistemas críticos que acabamos de implementar: el **Sistema de Seguridad (Roles/Permisos)** y el **Sistema 

# Documentación Técnica: Seguridad y Auditoría

## 1. Sistema de Roles y Permisos (RBAC)
El sistema de seguridad se basa en el paquete **Spatie Laravel Permission**, implementando un modelo de Control de Acceso Basado en Roles (RBAC).

### Arquitectura de "Llaves y Llaveros"
*   **Permisos (Llaves):** Acciones atómicas que un usuario puede realizar (ej: `crear incidencias`, `reservar espacios`).
*   **Roles (Llaveros):** Conjuntos de permisos agrupados por perfil laboral o ciudadano.

### Roles Definidos
1.  **`super-admin`**: Tiene acceso total. Se salta cualquier restricción de seguridad mediante un `Gate::before`.
2.  **`tecnico`**: Orientado a empleados municipales. Permisos para gestionar incidencias y ver estadísticas.
3.  **`ciudadano`**: Rol base para todos los usuarios de la App. Permite crear incidencias y solicitar reservas.

### Niveles de Acceso Ciudadano (Regla Especial)
A diferencia de los roles estáticos, el acceso ciudadano se segmenta por el campo `is_verified` en el modelo `User`:
*   **No Verificado:** Solo lectura de contenido público.
*   **Verificado:** Acceso total a votaciones, reservas y reporte de incidencias.
*   *Implementación:* Se utiliza el middleware personalizado `EnsureCitizenIsVerified` para proteger estas rutas.

### Comandos Útiles para Desarrolladores
*   **Comprobar permiso:** `$user->can('votar')`
*   **Asignar rol:** `$user->assignRole('tecnico')`
*   **Dar permiso individual (Excepción):** `$user->givePermissionTo('ver estadisticas')`

---

## 2. Sistema de Auditoría Global (Logs)
Se ha implementado un sistema de trazabilidad completa para cumplir con las normativas de transparencia municipal y auditoría forense.

### Funcionamiento Técnico
El sistema utiliza dos mecanismos automáticos para que ningún rastro se pierda:

#### A. Trait `Auditable` (Auditoría de Datos)
Ubicado en `app/Traits/Auditable.php`. Se inyecta en los modelos mediante `use Auditable;`.
*   **Automático:** Detecta los eventos de Eloquent (`created`, `updated`, `deleted`).
*   **Inteligente:** En las actualizaciones (`updated`), solo registra los campos que han cambiado, guardando el valor antiguo y el nuevo en formato JSON.
*   **Polimórfico:** Todos los logs de cualquier tabla (Usuarios, Incidencias, Reservas) se guardan en la misma tabla centralizada `audit_logs`.

#### B. Listener `AuditLogin` (Auditoría de Accesos)
Ubicado en `app/Listeners/AuditLogin.php`.
*   **Event-Driven:** Escucha el evento nativo de Laravel `Illuminate\Auth\Events\Login`.
*   **Contextual:** Registra el ID del usuario, la fecha, la dirección IP y el "User Agent" (navegador o dispositivo móvil).

### Estructura del Log (Tabla `audit_logs`)
| Campo            | Descripción                                                |
| :--------------- | :--------------------------------------------------------- |
| `user_id`        | Quién realizó la acción.                                   |
| `action`         | Tipo de acción (`created`, `updated`, `deleted`, `login`). |
| `auditable_type` | El modelo afectado (ej: `App\Models\Incidencia`).          |
| `auditable_id`   | El ID del registro afectado.                               |
| `old_values`     | JSON con los datos antes del cambio.                       |
| `new_values`     | JSON con los datos después del cambio.                     |
| `ip_address`     | Dirección IP de origen.                                    |
| `metadata`       | Datos extra (URL, método HTTP, navegador).                 |

---

## 3. Reglas de Implementación y Ética (IMPORTANTE)

### Qué auditar
Se debe incluir el trait `Auditable` en:
*   `User`, `Asociacion`, `Incidencia`, `HiloIncidencia`, `Reserva`, `Espacio`, `ProcesoParticipacion`.

### Qué NO auditar (Anonimato Legal)
**Está estrictamente prohibido** auditar el modelo `VotoProceso`. 
*   *Razón:* Auditar la creación de un voto vincularía al usuario con su respuesta en la tabla de logs, rompiendo el anonimato del voto exigido por ley. El sistema de participación solo audita quién ha entrado en la urna (`ParticipanteProceso`), pero nunca el contenido del voto.

### Mantenimiento
Para añadir auditoría a un nuevo módulo en el futuro, solo se requiere:
1.  Importar el Trait: `use App\Traits\Auditable;`
2.  Declararlo en la clase: `use Auditable;`

