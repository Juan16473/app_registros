@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 text-center">📊 Registros de Cerdos</h1>

    {{-- Filtro por rango de fechas y raza --}}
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
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Animales</h5>
                    <p class="card-text fs-3">{{ $total }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Machos</h5>
                    <p class="card-text fs-3">{{ $machos }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white shadow" style="background-color:#d63384;">
                <div class="card-body text-center">
                    <h5 class="card-title">Hembras</h5>
                    <p class="card-text fs-3">{{ $hembras }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Peso Promedio</h5>
                    <p class="card-text fs-3">{{ number_format($promedioPeso, 2) }} kg</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Gráficos --}}
    <div class="row">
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
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gráfico Pie (Machos vs Hembras)
    const ctx = document.getElementById('animalesChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: @json($labels),
            datasets: [{
                data: @json($data),
                backgroundColor: ['#198754', '#d63384'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Gráfico Barras (Peso promedio por raza)
    const ctx2 = document.getElementById('pesoRazaChart').getContext('2d');
    new Chart(ctx2, {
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
                y: {
                    beginAtZero: true,
                    ticks: { callback: function(value) { return value + ' kg'; } }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endsection
