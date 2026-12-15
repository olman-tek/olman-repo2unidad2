@extends('layouts.app')
@section('title', 'autos')

@section('content')
    <h2>Listado de autos</h2>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Código</th>
            <th>Nombre</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Año</th>
            <th>Precio</th>
            <th>Transmisión</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($autos as $auto)
            <tr>
                <td>{{ $auto->id }}</td>
                <td>{{ $auto->codigo }}</td>
                <td>{{ $auto->nombre }}</td>
                <td>{{ $auto->marca }}</td>
                <td>{{ $auto->modelo }}</td>
                <td>{{ $auto->anio }}</td>
                <td>{{ $auto->precio }}</td>
                <td>{{ $auto->trasmision }}</td>
                <td>{{ ucfirst($auto->estado) }}</td>
            </tr>
        @empty
            <tr><td colspan="7">No hay autos registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection