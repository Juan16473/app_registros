@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 text-center">Lista de Animales</h1>

    {{-- Mensaje de bienvenida según rol --}}
    @if(Auth::user()->role === 'empleado')
        <div class="alert alert-info">
            👋 Bienvenido, {{ Auth::user()->name }}. Solo puedes ver los animales.
        </div>
        <a href="{{ route('animales.exportar') }}" class="btn btn-success mb-3">
            📥 Descargar lista de animales en Excel
        </a>
    @elseif(Auth::user()->role === 'admin')
        <a href="{{ route('animales.exportar') }}" class="btn btn-primary mb-3">
            📥 Exportar todos los animales a Excel
        </a>
    @endif

    {{-- Tabla de animales --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Código</th>
                    <th>Raza</th>
                    <th>Sexo</th>
                    <th>Peso</th>
                    @if(Auth::user()->role === 'admin')
                        <th>Acciones</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($animales as $animal)
                    <tr>
                        <td>{{ $animal->codigo }}</td>
                        <td>{{ $animal->raza }}</td>
                        <td>{{ $animal->sexo }}</td>
                        <td>{{ $animal->peso }}</td>
                        @if(Auth::user()->role === 'admin')
                            <td>
                                <a href="{{ route('animales.edit', $animal->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('animales.destroy', $animal->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este animal?')">Eliminar</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ Auth::user()->role === 'admin' ? 5 : 4 }}" class="text-center">
                            No hay animales registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
