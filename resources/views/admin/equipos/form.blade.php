@extends('admin.layout')

@section('title', ($equipo ? 'Editar' : 'Nuevo') . ' Equipo - Admin OnAPB')

@section('content')
<div class="page-header">
    <h2><i class="bi bi-people-fill"></i> {{ $equipo ? 'Editar Equipo' : 'Nuevo Equipo' }}</h2>
    <a href="{{ route('admin.equipos.index') }}" class="btn-admin-outline">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="admin-card">
    <div class="card-body">
        <form method="POST" action="{{ $equipo ? route('admin.equipos.update', $equipo->id_equipo) : route('admin.equipos.store') }}" class="admin-form">
            @csrf
            @if($equipo) @method('PUT') @endif

            <div class="row">
                @if(session('admin_role') == 1)
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Club *</label>
                        <select name="id_club" class="form-select" required>
                            <option value="">Seleccionar club...</option>
                            @foreach($clubes as $club)
                                <option value="{{ $club->id_club }}" {{ old('id_club', $equipo->id_club ?? '') == $club->id_club ? 'selected' : '' }}>
                                    {{ $club->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_club')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                @else
                <input type="hidden" name="id_club" value="{{ session('admin_id_club') }}">
                @endif
                <div class="col-md-{{ session('admin_role') == 1 ? '4' : '6' }}">
                    <div class="mb-3">
                        <label class="form-label">Categoría *</label>
                        <select name="categoria" class="form-select" required>
                            <option value="">Seleccionar categoría...</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->nombre }}" {{ old('categoria', $equipo->categoria ?? '') == $cat->nombre ? 'selected' : '' }}>
                                    {{ $cat->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('categoria')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">División *</label>
                        <select name="division" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            @foreach(['A', 'B', 'C', 'D'] as $div)
                                <option value="{{ $div }}" {{ old('division', $equipo->division ?? '') == $div ? 'selected' : '' }}>
                                    {{ $div }}
                                </option>
                            @endforeach
                        </select>
                        @error('division')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-admin">
                <i class="bi bi-check-lg"></i> {{ $equipo ? 'Actualizar' : 'Crear Equipo' }}
            </button>
        </form>
    </div>
</div>
@endsection
