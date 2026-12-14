@extends('master')

@section('pestaña')
    <title>ÑAÑAÑAÑA</title>
@endsection

@section('titulo')
    <h1>Holi</h1>
@endsection

@section('contenido')
<form action="{{ route('actualizar', $producto->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre:</label>
        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ $producto->nombre }}">
    </div>

    <div class="mb-3">
        <label for="precio" class="form-label">Precio:</label>
        <input type="number" name="precio" id="precio" class="form-control" value="{{ $producto->precio }}">
    </div>

    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
@endsection
