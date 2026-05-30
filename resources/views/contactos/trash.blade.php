@extends('layouts.app')

@section('title', 'Papelera de Contactos')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="bi bi-trash3-fill me-2"></i>Papelera de Contactos</h2>
            <p class="text-muted mb-0">Recupera contactos eliminados o bórralos permanentemente.</p>
        </div>
        <a href="{{ route('contactos.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left-circle me-1"></i>Volver a Contactos
        </a>
    </div>

    @if($contacts->isEmpty())
        <div class="text-center py-5 bg-white rounded shadow-sm">
            <i class="bi bi-trash3" style="font-size: 4rem; color: #ccc;"></i>
            <h4 class="mt-3 text-muted">No hay contactos en la papelera</h4>
            <p class="text-muted">Los contactos eliminados aparecerán aquí para poder restaurarlos o eliminarlos permanentemente.</p>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Categorías</th>
                            <th>Eliminado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                            <tr>
                                <td>{{ $contact->first_name }} {{ $contact->last_name }}</td>
                                <td>{{ $contact->phone }}</td>
                                <td>
                                    @foreach($contact->categories as $category)
                                        <span class="badge rounded-pill" style="background-color: {{ $category->color }};">{{ $category->name }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $contact->deleted_at?->format('d/m/Y H:i') }}</td>
                                <td class="text-end">
                                    <form action="{{ route('contactos.restore', $contact->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-arrow-counterclockwise"></i> Restaurar
                                        </button>
                                    </form>
                                    <form action="{{ route('contactos.force-delete', $contact->id) }}" method="POST" class="d-inline ms-2" onsubmit="return confirm('¿Eliminar este contacto de forma permanente?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-x-circle"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $contacts->links() }}
        </div>
    @endif
</div>
@endsection
