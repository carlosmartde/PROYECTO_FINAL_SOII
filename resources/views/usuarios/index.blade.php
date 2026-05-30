@extends('layouts.app')

@section('title', 'Mantenimiento de Usuarios')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2><i class="bi bi-people-fill me-2 text-primary"></i>Mantenimiento de Usuarios</h2>
        <p class="text-muted">Administra los usuarios del sistema, asigna roles (Administrador/Usuario) y activa/desactiva cuentas.</p>
    </div>

    <!-- Tabla de Usuarios -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-table me-2"></i>Lista de Usuarios Registrados</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Usuario</th>
                            <th>Correo Electrónico</th>
                            <th>Rol</th>
                            <th>Estatus</th>
                            <th>Último Acceso</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        @if($user->avatar)
                                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="rounded-circle me-3 border" width="40" height="40">
                                        @else
                                            <div class="rounded-circle me-3 bg-light border d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="bi bi-person-fill text-secondary"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold">{{ $user->name }}</div>
                                            <small class="text-muted">ID: {{ $user->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->role_id == 1)
                                        <span class="badge bg-danger"><i class="bi bi-shield-fill-check me-1"></i>Administrador</span>
                                    @else
                                        <span class="badge bg-secondary"><i class="bi bi-person me-1"></i>Usuario Estándar</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->status == 'activo')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle-fill me-1"></i>Activo</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="bi bi-dash-circle-fill me-1"></i>Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $user->last_login ? $user->last_login->format('d/m/Y h:i A') : 'Nunca' }}
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('usuarios.edit', $user) }}" class="btn btn-sm btn-outline-primary me-1" title="Editar Rol o Estatus">
                                        <i class="bi bi-pencil"></i> Editar
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('usuarios.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar permanentemente a este usuario? Todos sus contactos se perderán.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-sm btn-light border-0 text-muted" disabled title="No puedes eliminarte a ti mismo">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Paginación -->
        @if($users->hasPages())
            <div class="card-footer bg-white border-top d-flex justify-content-center py-3">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
