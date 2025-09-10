@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 text-center">🐷 Panel del Veterinario</h1>

    <div class="alert alert-info text-center">
        👨‍⚕️ Bienvenido, {{ Auth::user()->name }}  
        Aquí solo los veterinarios pueden entrar.
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">📋 Registros Clínicos</h5>
                    <p class="card-text">Ver y agregar los registros clínicos de cada cerdo.</p>
                    <a href="#" class="btn btn-primary">Ver Registros</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">💉 Tratamientos</h5>
                    <p class="card-text">Registrar vacunas, desparasitaciones y tratamientos médicos.</p>
                    <a href="#" class="btn btn-success">Agregar Tratamiento</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
