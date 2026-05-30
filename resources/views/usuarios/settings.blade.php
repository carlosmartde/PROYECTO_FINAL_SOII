@extends('layouts.app')

@section('title', 'Configuración de Perfil')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2><i class="bi bi-gear-fill me-2 text-primary"></i>Configuración de Usuario</h2>
        <p class="text-muted">Personaliza tus datos, cambia tu contraseña y configura tus preferencias de visualización.</p>
    </div>

    <div class="row">
        <!-- Panel Izquierdo: Configuración General y Preferencias -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person-fill me-2 text-primary"></i>Información del Perfil</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('usuarios.update-settings') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Preferencias estéticas y funcionales (Tabla Settings) -->
                        <h5 class="fw-bold my-4 border-bottom pb-2 text-primary"><i class="bi bi-sliders me-2"></i>Preferencias de Interfaz</h5>

                        <div class="mb-3">
                            <label for="theme" class="form-label">Tema Visual</label>
                            <select name="theme" id="theme" class="form-select @error('theme') is-invalid @enderror" required>
                                <option value="light" {{ old('theme', $user->setting?->theme) == 'light' ? 'selected' : '' }}>Claro</option>
                                <option value="dark" {{ old('theme', $user->setting?->theme) == 'dark' ? 'selected' : '' }}>Oscuro (Dark Mode)</option>
                            </select>
                            @error('theme')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="items_per_page" class="form-label">Contactos por Página</label>
                            <input type="number" class="form-control @error('items_per_page') is-invalid @enderror" id="items_per_page" name="items_per_page" value="{{ old('items_per_page', $user->setting?->items_per_page ?? 15) }}" min="5" max="100" required>
                            <div class="text-muted small mt-1">Configura cuántos registros deseas listar por defecto.</div>
                            @error('items_per_page')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="language" class="form-label">Idioma</label>
                            <select name="language" id="language" class="form-select @error('language') is-invalid @enderror" required>
                                <option value="es" {{ old('language', $user->setting?->language) == 'es' ? 'selected' : '' }}>Español</option>
                                <option value="en" {{ old('language', $user->setting?->language) == 'en' ? 'selected' : '' }}>English</option>
                            </select>
                            @error('language')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-check form-switch p-2 ps-5 border rounded bg-light">
                            <input class="form-check-input mt-1 me-2" type="checkbox" role="switch" id="notifications_enabled" name="notifications_enabled" value="1" {{ old('notifications_enabled', $user->setting?->notifications_enabled) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold cursor-pointer" for="notifications_enabled">Activar Notificaciones Locales</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar Preferencias</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Panel Derecho: Cambiar Contraseña -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-key-fill me-2 text-danger"></i>Cambiar Contraseña</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('usuarios.change-password', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Contraseña Actual <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required placeholder="Ingresa tu contraseña actual">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Nueva Contraseña <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Mínimo 8 caracteres">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirmar Nueva Contraseña <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="Repite la nueva contraseña">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger"><i class="bi bi-shield-lock me-1"></i>Actualizar Contraseña</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
