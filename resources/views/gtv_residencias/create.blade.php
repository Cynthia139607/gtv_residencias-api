@extends('layouts.app')

@section('title', 'Registrar Residencia')

@section('content')
<div class="container mt-4">

    <h2 class="mb-3">Registrar Nueva Residencia</h2>

    <form method="POST" action="{{ route('residencias.store') }}">
        @csrf

        @include('gtv_residencias.form')

        <button type="submit" class="btn btn-success mt-3">💾 Guardar Residencia</button>
        <a href="{{ route('residencias.index') }}" class="btn btn-secondary mt-3">⬅ Cancelar</a>
    </form>

</div>
@endsection
