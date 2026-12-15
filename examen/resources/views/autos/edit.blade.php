@extends('layouts.app')
@section('title', 'Editar auto')

@section('content')
    <h2>Editar auto #{{ $auto->id }}</h2>

    <form method="POST" action="{{ route('autos.update', $auto) }}">
        @csrf
        @method('PUT')
        @include('autos._form', ['auto' => $auto])

        <br><br>
        <button type="submit" class="btn">Actualizar</button>
        <a href="{{ route('autos.index') }}" class="btn btn-gray">Cancelar</a>
    </form>
@endsection