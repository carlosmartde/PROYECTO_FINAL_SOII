@extends('layouts.app')

@section('title', 'Editar Categoría')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('categorias.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Regresar a Categorías
        </a>
    </div>

    <div class="card border-0 shadow-sm col-lg-6 mx-auto">
        <div class="card-header bg-white border-bottom p-4">
            <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Editar Categoría</h4>
            <p class="text-muted mb-0 small">Modifica los campos que desees cambiar.</p>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('categorias.update', $categoria) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nombre de Categoría <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $categoria->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="2">{{ old('description', $categoria->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="color" class="form-label">Color Distintivo <span class="text-danger">*</span></label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" class="form-control form-control-color border" id="color" name="color" value="{{ old('color', $categoria->color) }}" title="Elige un color">
                            <span class="text-muted small">Selecciona una tonalidad</span>
                        </div>
                        @error('color')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="icon" class="form-label">Ícono <span class="text-danger">*</span></label>
                        <select name="icon" id="icon" class="form-select @error('icon') is-invalid @enderror" required onchange="updateIconPreview(this.value)">
                            <option value="tag" {{ old('icon', $categoria->icon) == 'tag' ? 'selected' : '' }}>Etiqueta</option>
                            <option value="briefcase" {{ old('icon', $categoria->icon) == 'briefcase' ? 'selected' : '' }}>Maletín / Trabajo</option>
                            <option value="heart" {{ old('icon', $categoria->icon) == 'heart' ? 'selected' : '' }}>Corazón / Familia</option>
                            <option value="users" {{ old('icon', $categoria->icon) == 'users' ? 'selected' : '' }}>Usuarios / Amigos</option>
                            <option value="book" {{ old('icon', $categoria->icon) == 'book' ? 'selected' : '' }}>Libro / Educación</option>
                            <option value="activity" {{ old('icon', $categoria->icon) == 'activity' ? 'selected' : '' }}>Actividad / Salud</option>
                            <option value="star" {{ old('icon', $categoria->icon) == 'star' ? 'selected' : '' }}>Estrella / Favorito</option>
                            <option value="house" {{ old('icon', $categoria->icon) == 'house' ? 'selected' : '' }}>Casa / Hogar</option>
                            <option value="telephone" {{ old('icon', $categoria->icon) == 'telephone' ? 'selected' : '' }}>Teléfono</option>
                            <option value="envelope" {{ old('icon', $categoria->icon) == 'envelope' ? 'selected' : '' }}>Sobre / Email</option>
                            <option value="trophy" {{ old('icon', $categoria->icon) == 'trophy' ? 'selected' : '' }}>Trofeo / Deporte</option>
                            <option value="compass" {{ old('icon', $categoria->icon) == 'compass' ? 'selected' : '' }}>Brújula / Viajes</option>
                            <option value="credit-card" {{ old('icon', $categoria->icon) == 'credit-card' ? 'selected' : '' }}>Tarjeta / Pagos</option>
                        </select>
                        <div class="text-muted small mt-2">
                            Vista previa: <span id="iconPreview" class="badge bg-secondary p-2"><i class="bi bi-tag"></i></span>
                        </div>
                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-3 justify-content-end border-top pt-4 mt-4">
                    <a href="{{ route('categorias.index') }}" class="btn btn-light px-4">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-1"></i>Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function updateIconPreview(iconName) {
        const preview = document.getElementById('iconPreview');
        preview.innerHTML = `<i class="bi bi-${iconName}"></i>`;
    }
    // Initialize preview
    updateIconPreview(document.getElementById('icon').value);
</script>
@endsection
