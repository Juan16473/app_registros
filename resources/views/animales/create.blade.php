@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Registrar Animal</h1>

    {{-- Mostrar errores de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('animales.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="codigo" class="form-label">Código</label>
            <input type="text" class="form-control" name="codigo" id="codigo" required value="{{ old('codigo') }}">
        </div>

        <div class="mb-3">
            <label for="raza" class="form-label">Raza</label>
            <input type="text" class="form-control" name="raza" id="raza" required value="{{ old('raza') }}">
        </div>

        <div class="mb-3">
            <label for="sexo" class="form-label">Sexo</label>
            <select name="sexo" id="sexo" class="form-select" required>
                <option value="" disabled selected>Seleccione el sexo</option>
                <option value="Macho" {{ old('sexo') == 'Macho' ? 'selected' : '' }}>Macho</option>
                <option value="Hembra" {{ old('sexo') == 'Hembra' ? 'selected' : '' }}>Hembra</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="peso" class="form-label">Peso (kg)</label>
            <input type="number" step="0.01" class="form-control" name="peso" id="peso" required value="{{ old('peso') }}">
        </div>

        <div class="mb-3">
            <label for="estado" class="form-label">Estado inicial</label>
            <select name="estado" id="estado" class="form-select" required>
                <option value="" disabled selected>Seleccione estado</option>
                <option value="Saludable" {{ old('estado') == 'Saludable' ? 'selected' : '' }}>Saludable</option>
                <option value="Enfermo" {{ old('estado') == 'Enfermo' ? 'selected' : '' }}>Enfermo</option>
                <option value="Destete" {{ old('estado') == 'Destete' ? 'selected' : '' }}>Destete</option>
                <option value="Crecimiento" {{ old('estado') == 'Crecimiento' ? 'selected' : '' }}>Crecimiento</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
            <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" required value="{{ old('fecha_nacimiento') }}">
        </div>

        <button type="submit" class="btn btn-primary">Guardar Animal</button>
        <a href="{{ route('animales.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
