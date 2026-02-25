@extends('layouts.app')

@section('content')

<h2>Crear Categoría</h2>

<form action="{{ route('categorias.store') }}" method="POST">
    @csrf

    <div>
        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}">
        @error('nombre')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <br>
    <button type="submit">Guardar</button>
</form>

@endsection
