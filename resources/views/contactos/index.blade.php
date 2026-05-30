@extends('layouts.app')

@section('title', 'Mis Contactos')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h2><i class="bi bi-person-lines-fill me-2"></i>Mis Contactos</h2>
            <p class="text-muted mb-0">Gestiona y organiza tus números de teléfono e información personal.</p>
        </div>
        <div class="d-flex gap-2 mt-3 mt-md-0 flex-wrap">
            <a href="{{ route('contactos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Nuevo Contacto
            </a>
            <button id="importToggle" class="btn btn-outline-success" type="button" aria-expanded="false" aria-controls="importCollapse">
                <i class="bi bi-file-earmark-arrow-up me-1"></i>Importar CSV
            </button>
            <a href="{{ route('contactos.export') }}" class="btn btn-outline-primary">
                <i class="bi bi-file-earmark-arrow-down me-1"></i>Exportar CSV
            </a>
            <a href="{{ route('contactos.export-pdf') }}" class="btn btn-outline-secondary">
                <i class="bi bi-file-earmark-pdf me-1"></i>Exportar PDF
            </a>
            <a href="{{ route('contactos.trash') }}" class="btn btn-outline-danger">
                <i class="bi bi-trash me-1"></i>Papelera @if(isset($trashedCount) && $trashedCount)
                    <span class="badge bg-danger ms-1">{{ $trashedCount }}</span>
                @endif
            </a>
        </div>
    </div>

    <!-- Sección de Importación Colapsable -->
    <div class="mb-4" id="importCollapse" style="display: none;">
        <div class="card card-body border-0 shadow-sm">
            <h5 class="card-title"><i class="bi bi-file-excel me-2 text-success"></i>Importar contactos desde CSV</h5>
            <p class="text-muted small">Sube un archivo CSV con las columnas: <code>first_name</code>, <code>last_name</code>, <code>phone</code>, <code>email</code>, <code>address</code>, <code>city</code>, <code>country</code>, <code>notes</code>, <code>category</code>.</p>
            <form action="{{ route('contactos.import') }}" method="POST" enctype="multipart/form-data" class="row g-3 align-items-center">
                @csrf
                <div class="col-md-6 col-sm-8">
                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                </div>
                <div class="col-md-4 col-sm-4">
                    <button type="submit" class="btn btn-success"><i class="bi bi-upload me-1"></i>Procesar Importación</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Barra de Filtros y Búsqueda -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('contactos.index') }}" method="GET" class="row g-3">
                <div class="col-lg-6 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Buscar por nombre, apellido o teléfono..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-lg-3 col-md-4">
                    <select name="category" class="form-select" onchange="this.form.submit()">
                        <option value="">Todas las Categorías</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Buscar</button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#advancedSearchModal" title="Búsqueda Avanzada">
                        <i class="bi bi-sliders"></i>
                    </button>
                    @if(request()->anyFilled(['search', 'category', 'name', 'phone', 'favorite']))
                        <a href="{{ route('contactos.index') }}" class="btn btn-outline-danger" title="Limpiar Filtros">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Listado de Contactos -->
    @if($contacts->isEmpty())
        <div class="text-center py-5 bg-white rounded shadow-sm">
            <i class="bi bi-person-bounding-box" style="font-size: 4rem; color: #ccc;"></i>
            <h4 class="mt-3 text-muted">No se encontraron contactos</h4>
            <p class="text-muted">Prueba a realizar otra búsqueda o crea un nuevo contacto.</p>
            <a href="{{ route('contactos.create') }}" class="btn btn-primary mt-2">
                <i class="bi bi-plus-circle me-1"></i>Crear Primer Contacto
            </a>
        </div>
    @else
        <div class="row">
            @foreach($contacts as $contact)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm contact-card">
                        <div class="card-body position-relative">
                            <!-- Botón Favorito (Estrella) -->
                            <form action="{{ route('favoritos.toggle', $contact) }}" method="POST" class="position-absolute" style="top: 15px; right: 15px; z-index: 10;">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 border-0 text-decoration-none">
                                    <i class="bi {{ $contact->is_favorite ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}" style="font-size: 1.35rem;"></i>
                                </button>
                            </form>

                            <div class="d-flex align-items-center mb-3">
                                <!-- Imagen de perfil -->
                                <a href="{{ route('contactos.show', $contact) }}" class="text-decoration-none">
                                    @if($contact->image)
                                        <img src="{{ asset('storage/' . $contact->image->image_path) }}" alt="{{ $contact->first_name }}" class="rounded-circle me-3 border" width="60" height="60" style="object-fit: cover;">
                                    @else
                                        <div class="rounded-circle me-3 bg-light border d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                            <i class="bi bi-person-fill text-secondary" style="font-size: 2rem;"></i>
                                        </div>
                                    @endif
                                </a>
                                <div class="overflow-hidden">
                                    <a href="{{ route('contactos.show', $contact) }}" class="text-decoration-none text-dark hover-primary">
                                        <h5 class="mb-0 text-truncate fw-bold">{{ $contact->first_name }} {{ $contact->last_name }}</h5>
                                    </a>
                                    <small class="text-muted text-truncate d-block">
                                        <i class="bi bi-telephone-fill me-1 small"></i>{{ $contact->phone }}
                                    </small>
                                </div>
                            </div>

                            @if($contact->email)
                                <p class="card-text mb-1 text-truncate small text-muted">
                                    <i class="bi bi-envelope-fill me-1"></i>{{ $contact->email }}
                                </p>
                            @endif

                            @if($contact->city || $contact->country)
                                <p class="card-text mb-2 text-truncate small text-muted">
                                    <i class="bi bi-geo-alt-fill me-1"></i>{{ implode(', ', array_filter([$contact->city, $contact->country])) }}
                                </p>
                            @endif

                            <!-- Categorías -->
                            <div class="mb-3 flex-wrap d-flex gap-1">
                                @forelse($contact->categories as $category)
                                    <span class="badge rounded-pill small" style="background-color: {{ $category->color }};">
                                        <i class="bi bi-{{ $category->icon }} me-1"></i>{{ $category->name }}
                                    </span>
                                @empty
                                    <span class="badge rounded-pill bg-light text-secondary border small">Sin Categoría</span>
                                @endforelse
                            </div>
                        </div>

                        <!-- Acciones -->
                        <div class="card-footer bg-light border-0 d-flex justify-content-between p-3">
                            <a href="{{ route('contactos.show', $contact) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i> Detalle
                            </a>
                            <div class="d-flex gap-2">
                                <a href="{{ route('contactos.edit', $contact) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('contactos.destroy', $contact) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar este contacto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="d-flex justify-content-center mt-3">
            {{ $contacts->links() }}
        </div>
    @endif
</div>

<!-- Modal Búsqueda Avanzada -->
<div class="modal fade" id="advancedSearchModal" tabindex="-1" aria-labelledby="advancedSearchModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('contactos.search') }}" method="GET" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="advancedSearchModalLabel"><i class="bi bi-sliders me-2"></i>Búsqueda Avanzada</h5>
                <button type="button" class="btn-close" data-bs-toggle="modal" data-bs-target="#advancedSearchModal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="adv_name" class="form-label">Nombre o Apellido</label>
                    <input type="text" class="form-control" id="adv_name" name="name" value="{{ request('name') }}" placeholder="Ej: Juan">
                </div>
                <div class="mb-3">
                    <label for="adv_phone" class="form-label">Número de Teléfono</label>
                    <input type="text" class="form-control" id="adv_phone" name="phone" value="{{ request('phone') }}" placeholder="Ej: 555-1234">
                </div>
                <div class="mb-3">
                    <label for="adv_category" class="form-label">Categoría</label>
                    <select name="category" id="adv_category" class="form-select">
                        <option value="">Seleccionar Categoría</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="adv_favorite" name="favorite" value="1" {{ request('favorite') ? 'checked' : '' }}>
                    <label class="form-check-label" for="adv_favorite">Solo favoritos</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Aplicar Filtros</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const importToggle = document.getElementById('importToggle');
        const importCollapse = document.getElementById('importCollapse');

        if (!importToggle || !importCollapse) {
            return;
        }

        importToggle.addEventListener('click', function () {
            const isCurrentlyOpen = importCollapse.style.display !== 'none';
            if (isCurrentlyOpen) {
                importCollapse.style.display = 'none';
                importToggle.setAttribute('aria-expanded', 'false');
            } else {
                importCollapse.style.display = 'block';
                importToggle.setAttribute('aria-expanded', 'true');
            }
        });
    });
</script>
@endpush
@endsection
