@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalle Animal: {{ $animal->codigo }}</h1>

    <p><strong>Raza:</strong> {{ $animal->raza }}</p>
    <p><strong>Fecha Nacimiento:</strong> {{ $animal->fecha_nacimiento ? $animal->fecha_nacimiento->format('Y-m-d') : '-' }}</p>
    <p><strong>Peso:</strong> {{ $animal->peso ?? '-' }} kg</p>
    <p><strong>Sexo:</strong> {{ $animal->sexo ?? '-' }}</p>

    @if($animal->foto)
        <p><img src="{{ asset('storage/'.$animal->foto) }}" style="max-width:300px;"></p>
    @endif

    <a href="{{ route('animales.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
