@extends('layouts.app')

@section('title', 'Detalle de Contacto')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('contactos.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Regresar al Listado
        </a>
    </div>

    <div class="row">
        <!-- Columna de Perfil (Izquierda) -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Botón Favoritos -->
                        <div class="d-flex justify-content-end">
                            <form action="{{ route('favoritos.toggle', $contact) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 border-0 text-decoration-none" title="Marcar Favorito">
                                    <i class="bi {{ $contact->is_favorite ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}" style="font-size: 1.5rem;"></i>
                                </button>
                            </form>
                        </div>

                        <!-- Imagen -->
                        <div class="mb-3">
                            @if($contact->image)
                                <img src="{{ asset('storage/' . $contact->image->image_path) }}" alt="{{ $contact->first_name }}" class="rounded-circle border shadow-sm img-thumbnail" width="150" height="150" style="object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 150px; height: 150px;">
                                    <i class="bi bi-person-fill text-secondary" style="font-size: 5rem;"></i>
                                </div>
                            @endif
                        </div>

                        <h3 class="fw-bold mb-1">{{ $contact->first_name }} {{ $contact->last_name }}</h3>
                        <p class="text-muted mb-3"><i class="bi bi-telephone-fill me-1"></i>{{ $contact->phone }}</p>

                        <!-- Descargar Imagen si existe -->
                        @if($contact->image)
                            <a href="{{ route('contactos.download', $contact) }}" class="btn btn-sm btn-outline-success mb-3">
                                <i class="bi bi-download me-1"></i>Descargar Foto
                            </a>
                        @endif

                        <!-- Categorías -->
                        <div class="mb-4">
                            @forelse($contact->categories as $category)
                                <span class="badge rounded-pill px-3 py-2 me-1 mb-1" style="background-color: {{ $category->color }}; font-size: 0.85rem;">
                                    <i class="bi bi-{{ $category->icon }} me-1"></i>{{ $category->name }}
                                </span>
                            @empty
                                <span class="badge rounded-pill bg-light text-secondary border px-3 py-2" style="font-size: 0.85rem;">Sin Categoría</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="d-grid gap-2 border-top pt-3">
                        <a href="{{ route('contactos.edit', $contact) }}" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-1"></i>Editar Contacto
                        </a>
                        <form action="{{ route('contactos.destroy', $contact) }}" method="POST" onsubmit="return confirm('¿Está seguro de eliminar este contacto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash me-1"></i>Eliminar Contacto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna de Información Detallada (Derecha) -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom p-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-card-text text-primary me-2"></i>Información del Contacto</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6 border-bottom pb-2">
                            <span class="text-muted small d-block">Correo Electrónico</span>
                            <span class="fw-semibold">{{ $contact->email ?? 'No registrado' }}</span>
                        </div>
                        <div class="col-md-6 border-bottom pb-2">
                            <span class="text-muted small d-block">Teléfono</span>
                            <span class="fw-semibold">{{ $contact->phone }}</span>
                        </div>
                        <div class="col-md-6 border-bottom pb-2">
                            <span class="text-muted small d-block">Ciudad</span>
                            <span class="fw-semibold">{{ $contact->city ?? 'No registrado' }}</span>
                        </div>
                        <div class="col-md-6 border-bottom pb-2">
                            <span class="text-muted small d-block">País</span>
                            <span class="fw-semibold">{{ $contact->country ?? 'No registrado' }}</span>
                        </div>
                        <div class="col-12 border-bottom pb-2">
                            <span class="text-muted small d-block">Dirección</span>
                            <span class="fw-semibold">{{ $contact->address ?? 'No registrado' }}</span>
                        </div>
                        <div class="col-12">
                            <span class="text-muted small d-block">Notas o Comentarios</span>
                            <p class="mb-0 text-secondary" style="white-space: pre-line;">{{ $contact->notes ?? 'Sin comentarios' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bitácora de Auditoría (Cambios del Contacto) -->
            @php
                $auditLogs = \App\Models\AuditLog::where('table_name', 'contacts')
                    ->where('record_id', $contact->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
            @endphp
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom p-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Historial de Cambios (Auditoría)</h5>
                </div>
                <div class="card-body p-3">
                    @if($auditLogs->isEmpty())
                        <p class="text-muted small text-center my-3">No hay historial registrado para este contacto.</p>
                    @else
                        <div class="timeline" style="border-left: 2px solid #E5E7EB; padding-left: 20px; position: relative;">
                            @foreach($auditLogs as $log)
                                <div class="mb-3 position-relative">
                                    <div class="position-absolute" style="left: -27px; top: 3px; width: 12px; height: 12px; border-radius: 50%; background-color: {{ $log->action == 'create' ? '#10B981' : '#3B82F6' }};"></div>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                                        <h6 class="mb-0 fw-bold">
                                            @if($log->action == 'create')
                                                <span class="text-success"><i class="bi bi-plus-circle me-1"></i>Contacto Creado</span>
                                            @elseif($log->action == 'update')
                                                <span class="text-primary"><i class="bi bi-arrow-repeat me-1"></i>Contacto Actualizado</span>
                                            @else
                                                <span class="text-danger"><i class="bi bi-dash-circle me-1"></i>Contacto Eliminado</span>
                                            @endif
                                        </h6>
                                        <small class="text-muted">{{ $log->created_at->format('d/m/Y h:i A') }}</small>
                                    </div>
                                    <div class="bg-light rounded p-2 mt-2 small text-muted">
                                        <div><strong>IP:</strong> {{ $log->ip_address }} | <strong>Navegador:</strong> {{ Str::limit($log->user_agent, 70) }}</div>
                                        @if($log->action == 'update' && $log->old_values && $log->new_values)
                                            <div class="mt-1">
                                                <strong>Cambios realizados:</strong>
                                                @php
                                                    $old = $log->old_values;
                                                    $new = $log->new_values;
                                                    $changes = [];
                                                    foreach($new as $key => $val) {
                                                        if(array_key_exists($key, $old) && $old[$key] != $val && !in_array($key, ['updated_at', 'created_at'])) {
                                                            $changes[] = ucfirst(str_replace('_', ' ', $key)) . " ('" . ($old[$key] ?? 'vacío') . "' → '" . ($val ?? 'vacío') . "')";
                                                        }
                                                    }
                                                @endphp
                                                @if(count($changes) > 0)
                                                    <ul class="mb-0 mt-1 pl-3">
                                                        @foreach($changes as $change)
                                                            <li>{{ $change }}</li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <span>(Solo imagen o relaciones actualizadas)</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
