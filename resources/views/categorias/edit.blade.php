@extends('layouts.app')

@section('content')

<h2>Editar Categoría</h2>

<form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre) }}">
        @error('nombre')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <br>
    <button type="submit">Actualizar</button>
</form>

@endsection
