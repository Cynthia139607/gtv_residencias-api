@extends('layouts.app')

@section('title', 'Panel de Control')

@section('content')
<div class="container mt-4">

    <h2 class="fw-bold mb-4 text-center">📌 Panel de Control</h2>

    <div class="row g-4 justify-content-center">

        {{-- Tarjeta: Total de residencias --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4 text-white" style="background: #0077b6;">
                <div class="card-body text-center p-4">
                    <h1 class="display-4 fw-bold">{{ App\Models\GtvResidencia::count() }}</h1>
                    <p class="card-text fs-5">Residencias Registradas</p>
                    <a href="{{ route('residencias.index') }}" class="btn btn-light mt-3 rounded-pill px-4">
                        📄 Ver listado
                    </a>
                </div>
            </div>
        </div>

        {{-- Tarjeta: Registrar nueva --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4 text-white" style="background: #2a9d8f;">
                <div class="card-body text-center p-4">
                    <h1 class="display-4 fw-bold">➕</h1>
                    <p class="card-text fs-5">Registrar Residencia</p>
                    <a href="{{ route('residencias.create') }}" class="btn btn-light mt-3 rounded-pill px-4">
                        ✍ Registrar
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
