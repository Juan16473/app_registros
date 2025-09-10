@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Animal</h1>

    @if ($errors->any())
        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('animales.update', $animal) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Código</label>
            <input type="text" name="codigo" class="form-control" value="{{ old('codigo', $animal->codigo) }}" required>
        </div>

        <div class="mb-3">
            <label>Raza</label>
            <input type="text" name="raza" class="form-control" value="{{ old('raza', $animal->raza) }}" required>
        </div>

        <div class="mb-3">
            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento', optional($animal->fecha_nacimiento)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label>Peso (kg)</label>
            <input type="number" step="0.01" name="peso" class="form-control" value="{{ old('peso', $animal->peso) }}">
        </div>

        <div class="mb-3">
            <label>Sexo</label>
            <select name="sexo" class="form-control">
                <option value="">--</option>
                <option value="macho" {{ old('sexo', $animal->sexo)=='macho' ? 'selected' : '' }}>Macho</option>
                <option value="hembra" {{ old('sexo', $animal->sexo)=='hembra' ? 'selected' : '' }}>Hembra</option>
            </select>
        </div>

        @if($animal->foto)
            <div class="mb-3">
                <label>Foto actual</label><br>
                <img src="{{ asset('storage/'.$animal->foto) }}" alt="foto" style="max-width:150px;">
            </div>
        @endif

        <div class="mb-3">
            <label>Cambiar Foto (opcional)</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button class="btn btn-success">Actualizar</button>
        <a href="{{ route('animales.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
