


¡Por supuesto! Redactar una buena documentación técnica es una de las tareas más importantes de un Arquitecto de Software. Un proyecto bien documentado sobrevive a los cambios de equipo y facilita enormemente el mantenimiento.

Aquí tienes el **Documento de Arquitectura y Base de Datos** estructurado en formato *Markdown*. Puedes copiarlo y guardarlo en un archivo llamado `README_ARQUITECTURA.md` en la raíz de tu proyecto Laravel.

---

#  Documentación de Arquitectura: Plataforma Integral de Gestión Municipal

## 1. Visión General del Proyecto
Plataforma municipal desarrollada en **Laravel 11+** que centraliza la gestión de usuarios (padrón), reservas de espacios, incidencias urbanas y participación ciudadana. 

El frontend móvil está desarrollado en **React Native (Expo)**, pero **NO consume una API REST**. Funciona como un contenedor **WebView** que renderiza las vistas de Laravel (Blade/Livewire). La comunicación entre el hardware nativo (FaceID/GPS) y la web se realiza mediante inyección de Javascript y un token de puente (`mobile_bridge_token`) para auto-autenticar la sesión web de Laravel.

---

## 2. Decisiones Arquitectónicas Clave (ADRs)

1. **Sin API REST (Sesiones Nativas):** Al usar un WebView, prescindimos de tokens Bearer (Sanctum/Passport) en cada petición. Usamos el driver de sesiones de base de datos de Laravel (`SESSION_DRIVER=database`).
2. **Tablas Maestras vs Enums:** Se ha prohibido el uso de `ENUMs` en la base de datos. Todos los estados, tipos y niveles se gestionan mediante **Tablas Maestras (Lookup Tables)** (ej. `estados_reservas`, `tipos_acceso_espacios`). Esto permite al Ayuntamiento crear nuevos flujos desde un panel CRUD sin alterar el código ni hacer migraciones.
3. **Soft Deletes Obligatorios:** Las entidades principales (`users`, `espacios`, `incidencias`, `reservas`, `procesos_participacion`) usan el trait `SoftDeletes`. Nunca se borran registros físicamente para garantizar la integridad de la auditoría histórica.
4. **Auditoría Global:** Existe una tabla polimórfica `audit_logs` diseñada para registrar cada acción (creación, edición, cambio de estado) guardando la IP, el usuario y un JSON con los valores antiguos y nuevos.

---

## 3. Estructura de Módulos y Modelos (Eloquent)

###  Módulo 1: Usuarios, KYC y Asociaciones
Gestiona la identidad ciudadana, la verificación (KYC) y la pertenencia a entidades locales.

*   **`User`:** Modelo central. Incluye campos adaptados a España (`apellido_uno`, `apellido_dos`, `dni`).
    *   *Autenticación App-Web:* Usa el campo `mobile_bridge_token` para el login silencioso desde Expo tras validar la biometría.
*   **`UserDevice`:** Almacena los `expo_push_token` para enviar notificaciones Push. Un usuario puede tener múltiples dispositivos.
*   **`Asociacion` y la tabla Pivot (`asociacion_user`):**
    *   *Lógica de Negocio:* La relación Muchos a Muchos no es directa. Funciona como un **"Contrato"**.
    *   La tabla pivot incluye campos de estado (`estado_id`), auditoría (`aprobada_por`) y permisos delegados (`can_reserve`).
    *   *Uso en código:* `$usuario->asociaciones()->withPivot(['estado_id', 'can_reserve'])`.

###  Módulo 2: Reservas de Espacios y Aforos
Sistema de agendas complejas con control de aforos múltiples y prevención de overbooking.

*   **Patrón "Molde y Galleta":**
    *   **`HorarioRecurrenteEspacio` (El Molde):** Define la regla (ej. "Todos los lunes de 10h a 11h, aforo 20").
    *   **`SlotEspacio` (La Galleta):** Es la instancia física generada por un Cron Job para una fecha concreta (ej. "Lunes 16 de Marzo"). Es lo que el usuario realmente reserva.
    *   *Relación:* El slot guarda el `recurrencia_id` (`patronOrigen()`) para permitir modificaciones masivas si la regla cambia.
*   **`Reserva`:** Vincula a un `User` con un `SlotEspacio`. Incluye control de asistencia (`estado_asistencia_id`) para futuras penalizaciones automáticas (ej. si el usuario no asiste 3 veces).

###  Módulo 3: Incidencias Urbanas (GIS y Workflows)
Gestión de reportes ciudadanos con geolocalización y derivación automática.

*   **Datos Espaciales (GIS):**
    *   **`Zona`:** Almacena polígonos (`geometry`) que representan barrios o concejos.
    *   **`Incidencia`:** Almacena el punto exacto (`coordenadas` tipo `POINT`). El backend calculará matemáticamente en qué `Zona` cae la incidencia usando funciones espaciales (ej. `ST_Contains`).
*   **Máquina de Estados Dinámica:**
    *   **`EstadoIncidencia`:** En lugar de estados fijos, usa banderas booleanas (`is_initial`, `is_final`, `can_be_reopened`). El código se guía por estas banderas, permitiendo al Ayuntamiento renombrar o añadir pasos intermedios libremente.
*   **`HiloIncidencia`:** Trazabilidad completa. Guarda los mensajes entre ciudadano y técnico, notas internas (`es_interna`) y registra los cambios de estado (`antiguo_estado_id` -> `nuevo_estado_id`).

###  Módulo 4: Participación Ciudadana (Voto Anónimo)
Sistema de encuestas dinámicas y votaciones con estricto cumplimiento legal (LOPD/RGPD).

*   **Constructor Dinámico:**
    *   **`PreguntaProceso`:** Usa un campo JSON (`options`) casteado a `array` en Eloquent para almacenar las opciones de respuesta de forma flexible.
*   **Disociación de Datos (El Anonimato):**
    *   **`ParticipanteProceso` (El Censo):** Registra *quién* ha votado (`user_id` + `proceso_id`). Evita el doble voto mediante un índice `UNIQUE` en base de datos.
    *   **`VotoProceso` (La Urna):** Registra *qué* se ha votado (JSON con respuestas). **NO tiene relación con la tabla `users`**. Es matemáticamente imposible relacionar un voto con un ciudadano.
    *   *Transacción:* La inserción en ambas tablas debe hacerse siempre dentro de un `DB::transaction()` para garantizar la integridad.

---

## 4. Convenciones de Código Aplicadas

1.  **Nombres de Tablas:** En español y en plural (ej. `incidencias`, `asociaciones`).
2.  **Nombres de Modelos:** En español y en singular (ej. `Incidencia`, `Asociacion`). Se ha forzado la propiedad `protected $table` en todos los modelos para evitar que Laravel busque plurales en inglés (ej. *asociacions*).
3.  **Relaciones Semánticas:** Se han renombrado los métodos de relación para mejorar la legibilidad del código.
    *   En lugar de `$incidencia->user`, se usa `$incidencia->ciudadano`.
    *   En lugar de `$mensaje->user`, se usa `$mensaje->autor`.
4.  **Casteos (`$casts`):**
    *   Los campos `TINYINT(1)` se castean a `boolean`.
    *   Los campos `JSON` se castean a `array`.
    *   Las fechas se castean a `datetime` o `date` para aprovechar la librería Carbon.
5.  **Fat Models:** La lógica de consulta rápida se encapsula en el modelo (ej. `$slot->estaLleno()`) para mantener los controladores limpios.

---

## 5. Estado Actual del Desarrollo (Hand-off)

**Completado:**
 Diseño de Base de Datos (Migraciones normalizadas, GIS, Índices).
 Seeders Maestros (`MasterDataSeeder` con datos base).
 Modelos de Eloquent (Relaciones, Casteos, SoftDeletes).

**Próximos Pasos Pendientes:**
 **Puente de Autenticación:** Crear el controlador que reciba el `mobile_bridge_token` de Expo y ejecute `Auth::login()`.
 **Capa de Servicios (Service Pattern):** Extraer la lógica compleja (ej. cálculo de zonas GIS, transacciones de voto anónimo) a clases Service.
 **Middlewares y Roles:** Instalar `spatie/laravel-permission` y proteger las rutas web según el nivel de verificación del ciudadano o el rol del técnico.
