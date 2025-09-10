@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 text-center">📊 Dashboard de Cerdos</h1>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('home') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="fecha_inicio" class="form-label">Fecha inicio</label>
            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="{{ $fechaInicio }}">
        </div>
        <div class="col-md-3">
            <label for="fecha_fin" class="form-label">Fecha fin</label>
            <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="{{ $fechaFin }}">
        </div>
        <div class="col-md-3">
            <label for="raza" class="form-label">Raza</label>
            <select name="raza" id="raza" class="form-select">
                <option value="">-- Todas --</option>
                @foreach($todasLasRazas as $raza)
                    <option value="{{ $raza }}" {{ $razaFiltro == $raza ? 'selected' : '' }}>
                        {{ $raza }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Filtrar</button>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </form>

    {{-- Estadísticas rápidas --}}
    <div class="row mb-4">
        <x-stat-card title="Total Animales" value="{{ $total }}" color="primary"/>
        <x-stat-card title="Machos" value="{{ $machos }}" color="success"/>
        <x-stat-card title="Hembras" value="{{ $hembras }}" color="danger"/>
        <x-stat-card title="Peso Promedio" value="{{ number_format($promedioPeso, 2) }} kg" color="warning"/>
    </div>

    {{-- Gráficos --}}
    <div class="row mb-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Distribución por sexo</h5>
                    <canvas id="animalesChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Peso promedio por raza</h5>
                    <canvas id="pesoRazaChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Lista de animales --}}
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5 class="card-title">Animales</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Código</th>
                            <th>Raza</th>
                            <th>Sexo</th>
                            <th>Peso</th>
                            <th>Estado</th>
                            <th>Último registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($animales as $animal)
                            <tr>
                                <td>{{ $animal->codigo }}</td>
                                <td>{{ $animal->raza }}</td>
                                <td>{{ $animal->sexo }}</td>
                                <td>{{ $animal->peso }}</td>
                                <td>{{ $animal->estado ?? 'No registrado' }}</td>
                                <td>{{ $animal->registros->last()?->fecha ?? 'Sin registros' }}</td>
                                <td>
                                    {{-- Botón + Registro (todos los roles) --}}
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#registroModal{{ $animal->id }}">
                                        + Registro
                                    </button>

                                    {{-- Opciones solo para admin --}}
                                    @if(Auth::user()->role === 'admin')
                                        <a href="{{ route('animales.edit', $animal->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                        <form action="{{ route('animales.destroy', $animal->id) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>

                            {{-- Modal para agregar registro --}}
                            <div class="modal fade" id="registroModal{{ $animal->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('registros.store', $animal->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Registrar Actividad de {{ $animal->codigo }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>Fecha:</label>
                                                    <input type="date" name="fecha" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Peso (kg):</label>
                                                    <input type="number" name="peso" class="form-control" step="0.01" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Estado:</label>
                                                    <select name="estado" class="form-select" required>
                                                        <option value="Saludable">Saludable</option>
                                                        <option value="Enfermo">Enfermo</option>
                                                        <option value="Destete">Destete</option>
                                                        <option value="Crecimiento">Crecimiento</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Observaciones:</label>
                                                    <textarea name="observaciones" class="form-control" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Guardar Registro</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No hay animales registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Pie Chart: Machos vs Hembras
    new Chart(document.getElementById('animalesChart'), {
        type: 'pie',
        data: {
            labels: @json($labels),
            datasets: [{
                data: @json($data),
                backgroundColor: ['#198754', '#d63384'],
                borderWidth: 1
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    // Bar Chart: Peso promedio por raza
    new Chart(document.getElementById('pesoRazaChart'), {
        type: 'bar',
        data: {
            labels: @json($razas),
            datasets: [{
                label: 'Peso promedio (kg)',
                data: @json($pesos),
                backgroundColor: '#0d6efd',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { callback: v => v + ' kg' } }
            },
            plugins: { legend: { display: false } }
        }
    });
</script>
@endsection
