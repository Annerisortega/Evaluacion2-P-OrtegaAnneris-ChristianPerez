<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $productos = Producto::with('categoria')->get();
    return view('productos.index', compact('productos'));
}


    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $categorias = Categoria::all();
    return view('productos.create', compact('categorias'));
}


    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|string',
        'precio' => 'required|numeric|gt:0',
        'stock' => 'required|integer',
        'categoria_id' => 'required|exists:categorias,id'
    ]);

    Producto::create($request->all());

    return redirect()->route('productos.index')
                     ->with('success', 'Producto creado correctamente');
}

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(Producto $producto)
{
    $categorias = Categoria::all();
    return view('productos.edit', compact('producto', 'categorias'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
{
    $request->validate([
        'nombre' => 'required|string',
        'precio' => 'required|numeric|gt:0',
        'stock' => 'required|integer',
        'categoria_id' => 'required|exists:categorias,id'
    ]);

    $producto->update($request->all());

    return redirect()->route('productos.index')
                     ->with('success', 'Producto actualizado correctamente');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
{
    $producto->delete();

    return redirect()->route('productos.index')
                     ->with('success', 'Producto eliminado correctamente');
}

}
