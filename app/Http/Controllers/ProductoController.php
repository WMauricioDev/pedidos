<?php

namespace App\Http\Controllers;
use App\Models\Productos;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Productos::all();
        return response()->json([
            'productos' => $productos,
            'mensaje' => 'Productos obtenidos correctamente'
        ], 200);
    }

    public function store(Request $request)
    {
        $producto = new Productos();
        $producto->nombre = $request->nombre;
        $producto->precio = $request->precio;
        $producto->stock = $request->stock;
        $producto->estado = $request->input('estado', true);
        $producto->save();

        return response()->json($producto, 201);
    }

    public function show($id)
    {
        $producto = Productos::findOrFail($id);
        return response()->json($producto);
    }

    public function update(Request $request, $id)
    {
        $producto = Productos::findOrFail($id);
        $producto->nombre = $request->nombre;
        $producto->precio = $request->precio;
        $producto->stock = $request->stock;
        $producto->estado = $request->input('estado', $producto->estado);
        $producto->save();

        return response()->json($producto);
    }

    public function destroy($id)
    {
        $producto = Productos::findOrFail($id);
        $producto->delete();

        return response()->json(['message' => 'Producto eliminado correctamente']);
    }
}
