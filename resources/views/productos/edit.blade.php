@extends('layouts.app')

@section('content')

<h2>Editar Producto</h2>

<form action="{{ route('productos.update', $producto->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}">
        @error('nombre')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label>Precio:</label>
        <input type="text" name="precio" value="{{ old('precio', $producto->precio) }}">
        @error('precio')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label>Stock:</label>
        <input type="text" name="stock" value="{{ old('stock', $producto->stock) }}">
        @error('stock')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label>Categoría:</label>
        <select name="categoria_id">
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
        @error('categoria_id')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <br>
    <button type="submit">Actualizar</button>
</form>

@endsection
