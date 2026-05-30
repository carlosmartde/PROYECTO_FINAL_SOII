@extends('layouts.app')

@section('title', 'Nuevo Contacto')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('contactos.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Regresar al Listado
        </a>
    </div>

    <div class="card border-0 shadow-sm col-lg-8 mx-auto">
        <div class="card-header bg-white border-bottom p-4">
            <h4 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill text-primary me-2"></i>Agregar Nuevo Contacto</h4>
            <p class="text-muted mb-0 small">Completa la información del contacto en el formulario a continuación.</p>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('contactos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Sección de Imagen de Contacto -->
                <div class="mb-4 text-center">
                    <div class="position-relative d-inline-block">
                        <div id="imagePreview" class="rounded-circle bg-light border d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px; overflow: hidden;">
                            <i class="bi bi-camera-fill text-muted" style="font-size: 3rem;"></i>
                        </div>
                        <label for="image" class="btn btn-sm btn-primary rounded-circle position-absolute bottom-0 end-0" style="width: 32px; height: 32px; padding: 4px;" title="Subir Imagen">
                            <i class="bi bi-plus-lg"></i>
                            <input type="file" id="image" name="image" class="d-none" accept="image/*" onchange="previewFile()">
                        </label>
                    </div>
                    <div class="text-muted small mt-2">Sube una foto (.jpg, .png, máx. 2MB)</div>
                </div>

                <div class="row">
                    <!-- Datos Personales -->
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-primary"><i class="bi bi-person-fill me-2"></i>Datos Personales</h5>
                    
                    <div class="col-md-6 mb-3">
                        <label for="first_name" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name') }}" required placeholder="Ej: Juan">
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="last_name" class="form-label">Apellido <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name') }}" required placeholder="Ej: Pérez">
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Teléfono de Contacto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="Ej: +502 5555-5555 o 77777777">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Ej: juan.perez@correo.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Dirección y Ubicación -->
                    <h5 class="fw-bold my-4 border-bottom pb-2 text-primary"><i class="bi bi-geo-alt-fill me-2"></i>Ubicación</h5>

                    <div class="col-md-6 mb-3">
                        <label for="city" class="form-label">Ciudad</label>
                        <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city') }}" placeholder="Ej: Guatemala">
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="country" class="form-label">País</label>
                        <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" value="{{ old('country') }}" placeholder="Ej: Guatemala">
                        @error('country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label for="address" class="form-label">Dirección Domiciliar</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2" placeholder="Ej: Avenida Reforma 12-34, Zona 10">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Categorización y Notas -->
                    <h5 class="fw-bold my-4 border-bottom pb-2 text-primary"><i class="bi bi-tags-fill me-2"></i>Categorías e Información Adicional</h5>

                    <div class="col-12 mb-4">
                        <label class="form-label d-block fw-semibold mb-2">Categorías Asociadas</label>
                        @if($categories->isEmpty())
                            <div class="alert alert-info py-2">
                                No hay categorías disponibles. Crea una categoría primero para poder asignarla al contacto.
                                <a href="{{ route('categorias.create') }}">Crear categoría</a>
                            </div>
                        @else
                            <div class="d-flex flex-wrap gap-3">
                                @foreach($categories as $category)
                                    <div class="form-check form-check-inline border rounded p-2 px-3 shadow-sm d-flex align-items-center">
                                        <input class="form-check-input me-2 mt-0" type="checkbox" name="categories[]" id="cat_{{ $category->id }}" value="{{ $category->id }}" {{ is_array(old('categories')) && in_array($category->id, old('categories')) ? 'checked' : '' }}>
                                        <label class="form-check-label d-flex align-items-center cursor-pointer" for="cat_{{ $category->id }}">
                                            <span class="badge rounded-circle me-2 p-1" style="background-color: {{ $category->color }}; width: 22px; height: 22px; display: inline-flex; justify-content: center; align-items: center;">
                                                <i class="bi bi-{{ $category->icon }} text-white" style="font-size: 0.75rem;"></i>
                                            </span>
                                            {{ $category->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @error('categories')
                            <div class="text-danger small mt-2 d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-4">
                        <label for="notes" class="form-label">Notas o Comentarios</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Información adicional sobre el contacto...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-3 justify-content-end border-top pt-4">
                    <a href="{{ route('contactos.index') }}" class="btn btn-light px-4">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-1"></i>Guardar Contacto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewFile() {
        const preview = document.getElementById('imagePreview');
        const file = document.getElementById('image').files[0];
        const reader = new FileReader();

        reader.addEventListener("load", function () {
            preview.innerHTML = `<img src="${reader.result}" style="width: 100%; height: 100%; object-fit: cover;" />`;
        }, false);

        if (file) {
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
