@extends('layouts.app')

@section('title', 'Editar Residencia')

@section('content')
<div class="container mt-4">

    <h2 class="mb-3">Editar Residencia</h2>

    <form method="POST" action="{{ route('gtv_residencias.update', $residencia) }}">
        @csrf
        @method('PUT')

        @include('gtv_residencias.form')

        <button type="submit" class="btn btn-warning mt-3">💾 Actualizar</button>
        <a href="{{ route('gtv_residencias.index') }}" class="btn btn-secondary mt-3">⬅ Cancelar</a>
    </form>

</div>
@endsection
