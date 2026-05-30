@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h2>

    <!-- Tarjetas de Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Total de Contactos</p>
                            <h3 class="mb-0">{{ $totalContacts }}</h3>
                        </div>
                        <div style="font-size: 2.5rem; color: #3B82F6;">
                            <i class="bi bi-person-lines-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Favoritos</p>
                            <h3 class="mb-0">{{ $favoriteContacts }}</h3>
                        </div>
                        <div style="font-size: 2.5rem; color: #EC4899;">
                            <i class="bi bi-heart-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Categorías</p>
                            <h3 class="mb-0">{{ $totalCategories }}</h3>
                        </div>
                        <div style="font-size: 2.5rem; color: #8B5CF6;">
                            <i class="bi bi-tag-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Contactos en Papelera</p>
                            <h3 class="mb-0">{{ $trashedContacts }}</h3>
                        </div>
                        <div style="font-size: 2.5rem; color: #F97316;">
                            <i class="bi bi-trash3-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Último acceso</p>
                            <h6 class="mb-0">{{ auth()->user()->last_login?->diffForHumans() ?? 'Nunca' }}</h6>
                        </div>
                        <div style="font-size: 2.5rem; color: #10B981;">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Acciones Rápidas -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0">
                <div class="card-body">
                    <h5 class="card-title mb-3"><i class="bi bi-lightning-fill me-2"></i>Acciones Rápidas</h5>
                    <div class="btn-group flex-wrap" role="group">
                        <a href="{{ route('contactos.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Nuevo Contacto
                        </a>
                        <a href="{{ route('categorias.create') }}" class="btn btn-outline-primary">
                            <i class="bi bi-plus-lg me-2"></i>Nueva Categoría
                        </a>
                        <a href="{{ route('contactos.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-search me-2"></i>Ver Todos
                        </a>
                        <a href="{{ route('contactos.export-pdf') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-download me-2"></i>Exportar PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Contactos Recientes -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2"></i>Contactos Recientes
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($recentContacts->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-2">No hay contactos aún. <a href="{{ route('contactos.create') }}">Crear uno ahora</a></p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($recentContacts as $contact)
                                <div class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        @if($contact->image)
                                            <img src="{{ asset('storage/' . $contact->image->image_path) }}" alt="{{ $contact->first_name }}" 
                                                 class="rounded-circle me-3" width="45" height="45" style="object-fit: cover;">
                                        @else
                                            <div class="rounded-circle me-3 bg-light d-flex align-items-center justify-content-center" 
                                                 style="width: 45px; height: 45px;">
                                                <i class="bi bi-person-fill" style="color: #999;"></i>
                                            </div>
                                        @endif
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $contact->first_name }} {{ $contact->last_name }}</h6>
                                            <small class="text-muted">
                                                <i class="bi bi-telephone me-1"></i>{{ $contact->phone }}
                                            </small>
                                        </div>
                                        <div>
                                            @foreach($contact->categories as $category)
                                                <span class="badge" style="background-color: {{ $category->color }};">
                                                    {{ $category->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                        <a href="{{ route('contactos.edit', $contact) }}" class="btn btn-sm btn-outline-primary ms-2">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actividades Recientes -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-activity me-2"></i>Actividades
                    </h5>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    @forelse($recentActivities as $activity)
                        <div class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block">{{ $activity->created_at->diffForHumans() }}</small>
                            <small class="text-dark">
                                <strong>{{ ucfirst($activity->action) }}</strong> en {{ $activity->table_name }}
                            </small>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-muted small">Sin actividades recientes</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
