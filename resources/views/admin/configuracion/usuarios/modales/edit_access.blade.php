<div class="modal fade" tabindex="-1" id="modal_access_{{ $user->id }}">
    <div class="modal-dialog modal-dialog-centered mw-550px">
        <div class="modal-content border-0">
            <div class="modal-header border-0 pt-7 px-10">
                <h3 class="fw-bolder text-dark">{{ __('Gestionar Accesos:') }} {{ $user->name }}</h3>
            </div>
            <div class="modal-body px-10 pb-10">
                <form action="{{ route('admin.configuracion.usuarios.update-access', $user->id) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="mb-10">
                        <label class="form-label fw-bold fs-6 mb-3 text-primary">{{ __('Rol del Sistema') }}</label>
                        
                        @if(auth()->id() === $user->id && $user->hasRole('super-admin'))
                            <div class="alert alert-light-warning d-flex align-items-center p-5 rounded-pill">
                                <i class="ki-outline ki-information-5 fs-2x text-warning me-3"></i>
                                <span class="fw-bold text-gray-800">{{ __('Eres Super Admin (Protegido)') }}</span>
                            </div>
                            <input type="hidden" name="role" value="super-admin">
                        @else
                            <select name="role" class="form-select form-select-solid rounded-pill">
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold fs-6 mb-3 text-primary">{{ __('Permisos Individuales') }}</label>
                        <div class="bg-light p-5 rounded-4 border border-dashed border-gray-400">
                            <div class="row g-5">
                                @foreach($permisos as $permiso)
                                    @php
                                        // 1. ¿Es super-admin? (Tiene todo por Gate::before)
                                        $isSuperAdmin = $user->hasRole('super-admin');

                                        // 2. ¿Lo tiene por ROL normal? (Spatie standard)
                                        // Solo lo marcamos como 'viaRole' si no es super-admin para no confundir
                                        $viaRole = !$isSuperAdmin && $user->hasPermissionTo($permiso->name) && !$user->hasDirectPermission($permiso->name);
                                        
                                        // 3. ¿Lo tiene DIRECTO?
                                        $isDirect = $user->hasDirectPermission($permiso->name);
                                        
                                        // Determinar si debe estar marcado
                                        $shouldBeChecked = $isSuperAdmin || $viaRole || $isDirect;
                                    @endphp
                                    
                                    <div class="col-6">
                                        <label class="form-check form-check-custom form-check-solid form-check-sm">
                                            <input class="form-check-input" type="checkbox" name="permisos[]" 
                                                value="{{ $permiso->name }}" 
                                                {{ $shouldBeChecked ? 'checked' : '' }} 
                                                {{ ($isSuperAdmin || $viaRole) ? 'disabled' : '' }} />
                                            
                                            <span class="form-check-label {{ ($isSuperAdmin || $viaRole) ? 'text-muted italic' : 'text-gray-700' }} fs-7">
                                                {{ ucfirst($permiso->name) }}
                                                @if($isSuperAdmin)
                                                    <i class="ki-outline ki-crown fs-9 text-warning ms-1" title="Super-Admin: Acceso Total"></i>
                                                @elseif($viaRole)
                                                    <i class="ki-outline ki-shield-check fs-9 text-primary ms-1" title="Incluido en el rol"></i>
                                                @endif
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-10">
                        <button type="button" class="btn btn-light rounded-pill me-3" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-8">{{ __('Guardar') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>