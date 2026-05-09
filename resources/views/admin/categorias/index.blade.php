@extends('admin.layout')

@section('title', 'Categorías - Admin OnAPB')

@section('content')
<div class="mb-5 d-flex justify-content-between align-items-end">
    <div>
        <span class="text-primary fw-bold text-uppercase tracking-widest d-block mb-2">Estructura de Competencia</span>
        <h1 class="display-4 fw-bold font-header mb-0">Categorías<span class="text-primary">.</span></h1>
    </div>
    <a href="{{ route('admin.categorias.create') }}" class="btn-admin-primary">
        <i class="bi bi-plus-lg me-2"></i> NUEVA CATEGORÍA
    </a>
</div>

<div class="admin-card">
    @if($categorias->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-tag text-muted mb-3" style="font-size: 3rem;"></i>
            <p class="fs-5 text-muted">No hay categorías registradas.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="kinetic-table">
                <thead>
                    <tr>
                        <th>Categoría</th>
                        <th>Rango de Edad</th>
                        <th>Género</th>
                        <th>Tipo</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categorias as $cat)
                    <tr>
                        <td><span class="fw-bold fs-5 text-uppercase">{{ $cat->nombre }}</span></td>
                        <td>
                            <span class="fw-bold d-block">{{ $cat->edad_min }} - {{ $cat->edad_max }} años</span>
                        </td>
                        <td><span class="badge bg-light text-dark text-uppercase px-2 py-1">{{ $cat->genero ?? 'Mixto' }}</span></td>
                        <td>
                            @if($cat->es_libre)
                                <span class="badge bg-primary text-white text-uppercase px-2 py-1"><i class="bi bi-star-fill me-1"></i> LIBRE</span>
                            @else
                                <span class="text-muted fw-bold small text-uppercase">Estándar</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.categorias.edit', $cat->id_categoria) }}" class="btn btn-sm btn-light border me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.categorias.destroy', $cat->id_categoria) }}" method="POST" class="d-inline delete-form confirm-submit" data-confirm-text="¿Eliminar esta categoría?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
