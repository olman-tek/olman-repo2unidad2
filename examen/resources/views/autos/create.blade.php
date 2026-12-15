@extends('layouts.app')
@section('title', 'Nuevo auto')

@section('content')
    <h2>Nuevo auto</h2>

    <form method="POST" action="{{ route('autos.store') }}">
        @csrf
        @include('autos._form')

        <br><br>
        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('autos.index') }}" class="btn btn-gray">Cancelar</a>
    </form>
@endsection