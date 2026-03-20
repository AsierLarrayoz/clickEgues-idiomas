@role('super-admin')
<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->is('admin/configuracion*') ? 'here show' : '' }}">
    <span class="menu-link">
        <span class="menu-icon">
            <i class="ki-outline ki-setting-2 fs-2"></i>
        </span>
        <span class="menu-title">Configuración</span>
        <span class="menu-arrow"></span>
    </span>
    <div class="menu-sub menu-sub-accordion">
        <!-- Usuarios y Seguridad -->
        <div class="menu-item">
            <a class="menu-link {{ request()->is('admin/configuracion/usuarios*') ? 'active' : '' }}" href="#">
                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                <span class="menu-title">Usuarios y Roles</span>
            </a>
        </div>
        <!-- Incidencias -->
        <div class="menu-item">
            <a class="menu-link {{ request()->is('admin/configuracion/incidencias*') ? 'active' : '' }}" href="#">
                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                <span class="menu-title">Parámetros Incidencias</span>
            </a>
        </div>
        <!-- Espacios -->
        <div class="menu-item">
            <a class="menu-link {{ request()->is('admin/configuracion/espacios*') ? 'active' : '' }}" href="#">
                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                <span class="menu-title">Parámetros Espacios</span>
            </a>
        </div>
        <!-- Zonificación -->
        <div class="menu-item">
            <a class="menu-link {{ request()->is('admin/configuracion/zonas*') ? 'active' : '' }}" href="#">
                <span class="menu-icon"><i class="ki-outline ki-map fs-2"></i></span>
                <span class="menu-title">Zonificación (GIS)</span>
            </a>
        </div>
    </div>
</div>
@endrole