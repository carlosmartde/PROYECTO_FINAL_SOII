@extends('layouts.app')

@section('title', 'Gestionar Categorías')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h2><i class="bi bi-tag-fill me-2"></i>Gestión de Categorías</h2>
            <p class="text-muted mb-0">Organiza tus contactos en grupos temáticos con colores e iconos personalizados.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('categorias.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Nueva Categoría
            </a>
        </div>
    </div>

    <!-- Panel de Categorías -->
    <div class="row">
        @foreach($categories as $category)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm position-relative overflow-hidden">
                    <!-- Banda lateral con el color de la categoría -->
                    <div style="position: absolute; top: 0; left: 0; width: 6px; height: 100%; background-color: {{ $category->color }};"></div>
                    
                    <div class="card-body p-4 ps-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center">
                                <!-- Badge Icono -->
                                <div class="rounded-circle p-2 d-flex align-items-center justify-content-center text-white me-3" style="background-color: {{ $category->color }}; width: 45px; height: 45px;">
                                    <i class="bi bi-{{ $category->icon }}" style="font-size: 1.35rem;"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{ $category->name }}</h5>
                                    @if($category->is_predefined)
                                        <span class="badge bg-light text-secondary border small" style="font-size: 0.65rem;">Sistema</span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle small" style="font-size: 0.65rem;">Personalizada</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <p class="card-text text-muted small mb-3">
                            {{ $category->description ?? 'Sin descripción disponible.' }}
                        </p>

                        <!-- Estadísticas de contactos -->
                        @php
                            $contactsCount = $category->contacts()->where('user_id', auth()->id())->count();
                        @endphp
                        <div class="d-flex align-items-center text-muted small mb-2">
                            <i class="bi bi-people-fill me-2"></i>
                            <span>{{ $contactsCount }} {{ $contactsCount === 1 ? 'contacto' : 'contactos' }} en esta categoría</span>
                        </div>
                    </div>

                    <!-- Footer con acciones (solo si no es predefinida) -->
                    <div class="card-footer bg-light border-0 d-flex justify-content-end p-3 gap-2">
                        <a href="{{ route('contactos.index', ['category' => $category->id]) }}" class="btn btn-sm btn-outline-secondary me-auto" title="Ver Contactos">
                            <i class="bi bi-funnel"></i> Filtrar
                        </a>
                        
                        @if(!$category->is_predefined)
                            <a href="{{ route('categorias.edit', $category) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('categorias.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar esta categoría? Los contactos asociados no se eliminarán.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @else
                            <button class="btn btn-sm btn-light text-muted border-0" disabled title="Categoría del sistema bloqueada">
                                <i class="bi bi-lock-fill"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
