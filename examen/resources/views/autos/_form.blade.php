@php $auto = $auto ?? null; @endphp

<label for="codigo">Código</label>
<input type="text" id="codigo" name="codigo" value="{{ old('codigo', $auto?->codigo) }}">
@error('codigo') <div class="msg">{{ $message }}</div> @enderror

<label for="marca">Marca</label>
<input type="text" id="marca" name="marca" value="{{ old('marca', $auto?->marca) }}">
@error('marca') <div class="msg">{{ $message }}</div> @enderror

<label for="modelo">Modelo</label>
<input type="text" id="modelo" name="modelo" value="{{ old('modelo', $auto?->modelo) }}">
@error('modelo') <div class="msg">{{ $message }}</div> @enderror

<label for="anio">Año</label>
<input type="number" id="anio" name="anio" value="{{ old('anio', $auto?->anio) }}">
@error('anio') <div class="msg">{{ $message }}</div> @enderror

<label for="precio">Precio</label>
<input type="number" step="0.01" id="precio" name="precio" value="{{ old('precio', $auto?->precio) }}">
@error('precio') <div class="msg">{{ $message }}</div> @enderror

<label for
="trasmision">Transmisión</label>
<select id="trasmision" name="trasmision">
    <option value="">-- Seleccione --</option>
    @foreach (\App\Models\Auto::trasmisiones() as $trasmision)
        <option value="{{ $trasmision }}" @selected(old('trasmision', $auto?->trasmision) === $trasmision)>
            {{ ucfirst($trasmision) }}
        </option>
    @endforeach
</select>
@error('trasmision') <div class="msg">{{ $message }}</div> @enderror

<label for="estado">Estado</label>
<select id="estado" name="estado">
    <option value="">-- Seleccione --</option>
    @foreach (\App\Models\Auto::estados() as $estado)
        <option value="{{ $estado }}" @selected(old('estado', $auto?->estado) === $estado)>
            {{ ucfirst($estado) }}
        </option>
    @endforeach
</select>
@error('estado') <div class="msg">{{ $message }}</div> @enderror