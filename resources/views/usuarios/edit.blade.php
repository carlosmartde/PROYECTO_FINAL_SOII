@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('usuarios.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Regresar a Usuarios
        </a>
    </div>

    <div class="card border-0 shadow-sm col-lg-6 mx-auto">
        <div class="card-header bg-white border-bottom p-4">
            <h4 class="mb-0 fw-bold"><i class="bi bi-person-fill-gear text-primary me-2"></i>Editar Rol y Estado de Usuario</h4>
            <p class="text-muted mb-0 small">Actualiza los permisos de acceso y el estado de la cuenta del usuario.</p>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label text-muted small">Nombre de Usuario</label>
                    <input type="text" class="form-control" name="name" value="{{ old('name', $usuario->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small">Dirección de Correo</label>
                    <input type="email" class="form-control" name="email" value="{{ old('email', $usuario->email) }}" required>
                </div>

                <!-- Campos exclusivos de administrador -->
                @if(auth()->user()->role_id == 1)
                    <div class="mb-3">
                        <label for="role_id" class="form-label text-muted small">Rol del Sistema</label>
                        <select name="role_id" id="role_id" class="form-select @error('role_id') is-invalid @enderror" required {{ auth()->id() === $usuario->id ? 'disabled' : '' }}>
                            <option value="1" {{ old('role_id', $usuario->role_id) == 1 ? 'selected' : '' }}>Administrador</option>
                            <option value="2" {{ old('role_id', $usuario->role_id) == 2 ? 'selected' : '' }}>Usuario Estándar</option>
                        </select>
                        @if(auth()->id() === $usuario->id)
                            <input type="hidden" name="role_id" value="1">
                            <div class="text-muted small mt-1"><i class="bi bi-info-circle me-1"></i>No puedes degradar tu propio rol de administrador.</div>
                        @endif
                        @error('role_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label text-muted small">Estado de la Cuenta</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required {{ auth()->id() === $usuario->id ? 'disabled' : '' }}>
                            <option value="activo" {{ old('status', $usuario->status) == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="inactivo" {{ old('status', $usuario->status) == 'inactivo' ? 'selected' : '' }}>Inactivo (Bloqueado)</option>
                        </select>
                        @if(auth()->id() === $usuario->id)
                            <input type="hidden" name="status" value="activo">
                            <div class="text-muted small mt-1"><i class="bi bi-info-circle me-1"></i>No puedes desactivar tu propia cuenta.</div>
                        @endif
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                <div class="d-flex gap-3 justify-content-end border-top pt-4">
                    <a href="{{ route('usuarios.index') }}" class="btn btn-light px-4">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-1"></i>Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
