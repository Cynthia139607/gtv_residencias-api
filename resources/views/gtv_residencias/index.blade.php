{{-- resources/views/gtv_residencias/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Residencias Registradas')

@section('content')
<div class="container mt-4">

    <h2 class="mb-3">Residencias Registradas</h2>

    <a href="{{ route('residencias.create') }}" class="btn btn-primary mb-3">➕ Nueva Residencia</a>

    {{-- Mensaje de éxito --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tabla vacía --}}
    @if ($residencias->isEmpty())
        <div class="alert alert-warning">No hay residencias registradas.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No. Control</th>
                        <th>Empresa</th>
                        <th>Proyecto</th>
                        <th>Resid.</th>
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($residencias as $residencia)
                        <tr>
                            <td>{{ $residencia->no_de_control }}</td>
                            <td>{{ $residencia->nombre_empresa }}</td>
                            <td>{{ $residencia->proyecto }}</td>
                            <td>{{ $residencia->num_residentes }}</td>
                            <td class="d-flex gap-1">

                                <a href="{{ route('residencias.show', $residencia) }}" class="btn btn-info btn-sm">👁 Ver</a>
                                <a href="{{ route('residencias.edit', $residencia) }}" class="btn btn-warning btn-sm">✏ Editar</a>

                                <form action="{{ route('residencias.destroy', $residencia) }}" method="POST" onsubmit="return confirm('¿Eliminar residencia?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑 Eliminar</button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>
@endsection
