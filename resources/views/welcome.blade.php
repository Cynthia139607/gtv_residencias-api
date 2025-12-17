@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="container mt-4 text-center">

    <h1 class="mb-4">Bienvenido al Sistema de Residencias</h1>

    <p class="lead">Administra proyectos de residencias profesionales de forma rápida y segura.</p>

    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">Ir al Dashboard</a>

</div>
@endsection
