@extends('layouts.app')

@section('title', 'Detalles de Residencia')

@section('content')
<div class="container mt-4">

    <h2 class="mb-3">Detalles de la Residencia</h2>

    <div class="card">
        <div class="card-body">

            <strong>No. Control:</strong> {{ $residencia->no_de_control }} <br>
            <strong>Periodo:</strong> {{ $residencia->periodo }} <br>
            <strong>Proyecto:</strong> {{ $residencia->proyecto }} <br>
            <strong>Opción:</strong> {{ $residencia->opcion }} <br>
            <strong>Número de Residentes:</strong> {{ $residencia->num_residentes }} <br><hr>

            <strong>Empresa:</strong> {{ $residencia->nombre_empresa }} <br>
            <strong>Giro:</strong> {{ $residencia->giro }} <br>
            <strong>RFC:</strong> {{ $residencia->rfc }} <br>
            <strong>Domicilio:</strong> {{ $residencia->domicilio_dependencia }} <br>
            <strong>Colonia:</strong> {{ $residencia->colonia_dependencia }} <br>
            <strong>CP:</strong> {{ $residencia->cp_dependencia }} <br>
            <strong>Teléfono:</strong> {{ $residencia->tel_dependencia }} <br>
            <strong>Fax:</strong> {{ $residencia->fax_dependencia ?? 'N/A' }} <br><hr>

            <strong>Misión:</strong> {{ $residencia->mision ?? 'No especificado' }} <br>
            <strong>Titular:</strong> {{ $residencia->titular }} <br>
            <strong>Puesto del Titular:</strong> {{ $residencia->puesto_titular }} <br>

        </div>
    </div>

    <a href="{{ route('gtv_residencias.index') }}" class="btn btn-secondary mt-3">⬅ Regresar</a>

</div>
@endsection
