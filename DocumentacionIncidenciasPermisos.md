# Documentación Técnica: Sistema de Zonas GIS, Auditoría y Control de Accesos (RBAC)

**Proyecto:** Gestión Municipal - Click Egüés (Codename: TimeFox)  
**Fecha de Implementación:** 11 de Marzo de 2026  
**Módulos Afectados:** GIS (Leaflet/Zonas), Core (Traits de Auditoría), Seguridad (Spatie RBAC), Frontend (Layout Principal).  
**Autor:** Equipo de Desarrollo (Arquitectura Backend & UI/UX)  

---

## Resumen Ejecutivo

Durante esta iteración, se han abordado tres áreas críticas de la plataforma:
1. **Mejora del Motor GIS:** Personalización visual de los polígonos de zonas de incidencias.
2. **Estabilización del Core:** Resolución de un bug crítico de codificación en el sistema de logs de auditoría provocado por datos espaciales binarios.
3. **Arquitectura de Seguridad:** Implementación completa de un sistema de control de acceso basado en roles (RBAC) utilizando el estándar de la industria, previniendo fallos de seguridad como el auto-bloqueo de administradores.
4. **Unificación UI/UX:** Rediseño del componente de navegación principal (`Header`) bajo un patrón *Glassmorphism*, unificando la experiencia entre dispositivos móviles y de escritorio.

---

## 1. Módulo GIS: Parametrización Visual de Zonas

### 1.1. Contexto y Problema
El sistema permitía a los administradores dibujar zonas (polígonos) en un mapa mediante la librería Leaflet. Sin embargo, todas las zonas se renderizaban con el mismo color por defecto, lo que dificultaba la identificación visual en el mapa y en las tablas de datos cuando existían múltiples sectores superpuestos.

### 1.2. Solución Implementada
Se introdujo una capa de parametrización de color a nivel de base de datos y su correspondiente representación en el frontend.

* **Capa de Datos (Base de Datos y Modelo):**
    * Se creó una migración para añadir la columna `color_hex` (`VARCHAR(7)`) a la tabla `zonas`. Se definió un valor por defecto (`#3b82f6` - Azul primario) para mantener la retrocompatibilidad con las zonas ya existentes.
    * Se actualizó la propiedad `$fillable` del modelo `App\Models\Zona` para permitir la asignación masiva de este nuevo atributo.
* **Capa de Lógica (Controlador y Actions):**
    * En `ConfiguracionZonasController`, se amplió la regla de validación (`'color_hex' => 'required|string|max:7'`).
    * La clase de servicio `SaveZonaAction` fue modificada para persistir este dato antes de ejecutar el método `save()`.
* **Capa de Presentación (Frontend):**
    * **Formulario:** Se añadió un input nativo de HTML5 (`<input type="color">`) estilizado para integrarse con el diseño del panel.
    * **Tabla de Listado:** Se sustituyó el indicador estático de estado por un "Dot" dinámico (`<div class="w-15px h-15px rounded-circle">`) cuyo `background-color` se inyecta directamente desde el modelo.
    * **JavaScript (Leaflet):** Se actualizó el motor de renderizado WKT (Well-Known Text). Al transformar el polígono a un objeto Leaflet, el color se extrae del JSON inyectado (`zona.color_hex`) para que el mapa refleje exactamente la configuración de la base de datos.

---

## 2. Core: Resolución de Excepción en Logs de Auditoría

### 2.1. Descripción del Bug (`JsonEncodingException`)
Al intentar crear o actualizar una Zona en la base de datos, el framework lanzaba una excepción fatal: `Unable to encode attribute [old_values] for model [App\Models\AuditLog] to JSON: Malformed UTF-8 characters`.

**Causa Raíz:** El proyecto utiliza un Trait personalizado (`App\Traits\Auditable`) que intercepta los eventos de Eloquent (`created`, `updated`, `deleted`) para guardar un registro histórico de los cambios. Este Trait captura `$model->getOriginal()` y `$model->getDirty()` y los convierte a JSON. El problema surgía porque el campo `poligono` contiene una geometría espacial cruda (datos binarios gestionados por la extensión espacial de MySQL), los cuales no son codificables en formato UTF-8, rompiendo el serializador de PHP.

### 2.2. Resolución Arquitectónica
En lugar de modificar el modelo `Zona` (lo que requeriría acordarse de hacerlo en cada futuro modelo con geometrías), se optó por una solución universal dentro del propio Trait `Auditable.php`:

* Se introdujo una rutina de "limpieza de atributos" ("Sanitization") justo antes de persistir el registro en `AuditLog`.
* Mediante el uso de `array_diff_key`, el sistema ahora compara los arrays de valores contra un array de "campos excluidos por ser incompatibles" (actualmente configurado con `['poligono']`).
* **Impacto:** Los datos espaciales son ignorados en el log (lo cual es deseable, ya que auditar coordenadas binarias no aporta valor legible al administrador), mientras que el resto de campos textuales e identificadores se auditan correctamente.

---

## 3. Arquitectura de Seguridad y Control de Accesos (RBAC)

Para evitar construir un sistema de permisos desde cero, se integró el paquete `spatie/laravel-permission`, un estándar robusto en el ecosistema Laravel.

### 3.1. Niveles de Acceso y El Patrón "Super-Admin"
La arquitectura se divide en Roles (agrupaciones de permisos) y Permisos Directos (excepciones concedidas a usuarios específicos).
* **Super-Admin por Gate:** En `AppServiceProvider`, se implementó un `Gate::before`. Cualquier usuario con el rol `super-admin` recibe autorización `true` automática para cualquier acción, ignorando las tablas pivot de permisos. Esto reduce la carga en la base de datos y evita tener que sincronizar cada nuevo permiso creado con el rol principal.

### 3.2. Gestión de Usuarios y Roles (`UsuarioController`)
Se desarrolló una interfaz administrativa que permite visualizar y modificar los accesos del personal en una sola pantalla.

* **Prevención de Consultas N+1:** El controlador utiliza Eager Loading (`User::with(['roles', 'permissions'])`) para asegurar un rendimiento óptimo al cargar la tabla de usuarios.
* **Lógica UI Inteligente en el Modal de Accesos:**
    * **Jerarquía Visual:** El administrador visualiza primero el Rol base y, en un panel secundario, los permisos individuales.
    * **Estados Deshabilitados:** Si un permiso ya está incluido dentro del rol seleccionado, su *checkbox* aparece marcado pero deshabilitado (`disabled`). Esto previene que un administrador intente asignar un permiso directo redundante o intente revocar un permiso base sin cambiar el rol entero.
    * **Representación del Super-Admin:** Si el usuario editado es un `super-admin`, la interfaz asume el comportamiento del `Gate` y muestra todos los permisos marcados y deshabilitados, acompañados de una iconografía específica (👑) para evitar confusiones sobre su nivel real de acceso.

### 3.3. Seguridad Crítica: Sistema Anti "Lock-out"
Se detectó un riesgo de seguridad en la usabilidad: un `super-admin` podría modificar su propio rol accidentalmente, degradando sus permisos y bloqueándose fuera del sistema.
* **Solución Backend:** Se añadió una validación estricta en el método `updateAccess`. Si el `auth()->id()` coincide con el ID del usuario modificado, el usuario actualmente tiene el rol `super-admin` y la petición (`Request`) intenta asignar un rol diferente, la operación es rechazada con un código HTTP 403 / Redirección con error.
* **Solución Frontend:** Si el administrador logueado abre su propio modal, el selector de roles se oculta y se reemplaza por un bloque de advertencia inmutable ("Eres Super Admin - Protegido"), pasando el valor de forma oculta (`input type="hidden"`).

### 3.4. Matriz de Configuración Centralizada (`RolePermisoController`)
Se construyó un panel dedicado a la creación topológica de roles y permisos.
* **Estructura:** Pantalla dividida. Columna izquierda para creación rápida (Formularios simples) y columna derecha para asignación de permisos a roles.
* **Acordeones Optimizados:** En lugar de una matriz (tabla) gigante que dificultaría la lectura en pantallas pequeñas, se implementó un sistema de acordeones por rol, que despliega los permisos asignables agrupados.

---

## 4. Unificación de Interfaz: Rediseño del Header

### 4.1. Análisis del Diseño Anterior
El `header` anterior presentaba un diseño anticuado, con comportamientos dispares entre las versiones Mobile (donde elementos clave desaparecían) y Desktop. Además, contenía elementos visualmente pesados.

### 4.2. Mejoras Implementadas (Glassmorphism & Consistencia)
Se reescribió la capa de presentación del Header (`index.blade.php` / `layout.app`) con los siguientes principios:

* **Estética "Glassmorphism":** Se aplicó un fondo semitransparente (`rgba(255, 255, 255, 0.85)`) con un desenfoque de fondo (`backdrop-filter: blur(12px)`). Esto permite que el mapa o el contenido subyacente se perciba sutilmente al hacer scroll, dando un aspecto Premium a la aplicación.
* **Consistencia Responsive:** Se eliminaron las reglas de ocultación de Bootstrap (`d-none`, `d-lg-block`). El branding institucional ("Gestión Municipal") y los elementos de navegación crítica ahora mantienen una estructura idéntica tanto en un smartphone como en un monitor de 27 pulgadas, asegurando que la memoria muscular del usuario no se vea afectada al cambiar de dispositivo.
* **Micro-interacciones:**
    * El avatar de usuario incorpora un efecto de elevación (`translateY(-2px)`) y sombra dinámica al *hover*.
    * El selector de idiomas (ahora un botón estilo cápsula, mucho menos invasivo) incluye transiciones suaves de color de fondo.
* **Preparación para Padrón (Status Indicator):** Se añadió un "badge" dinámico (punto verde o gris) acoplado al avatar del usuario. Este elemento visual está programado (`{{ Auth::user()->is_verified ? 'bg-success' : 'bg-gray-400' }}`) para integrarse en el próximo sprint con el sistema de verificación de Padrón, permitiendo identificar de un vistazo si el ciudadano está verificado institucionalmente.

---
**Siguiente Hito Arquitectónico Propuesto:** Desarrollo del servicio de integración con el Padrón Municipal para la validación bidireccional de ciudadanos (Activación de la flag `is_verified`).