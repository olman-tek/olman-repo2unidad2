@extends('layouts.app')
@section('title', 'Iniciar sesión')

@section('content')
    <h2>Iniciar sesión</h2>

    @if ($errors->has('credenciales'))
        <div class="alert error">{{ $errors->first('credenciales') }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}">
        @error('usuario') <div class="msg">{{ $message }}</div> @enderror

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password">
        @error('password') <div class="msg">{{ $message }}</div> @enderror

        <br><br>
        <button type="submit" class="btn">Entrar</button>
    </form>
@endsection