<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // Leer todos los productos (C[R]UD)
    public function index()
    {
        $productos = Producto::all();
        return response()->json($productos, 200);
    }

    // Crear un producto ([C]RUD)
    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|unique:productos',
            'nombre' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'porcentaje_impuesto' => 'required|numeric|min:0'
        ]);

        $producto = Producto::create($request->all());

        return response()->json([
            'mensaje' => 'Producto creado con éxito',
            'producto' => $producto
        ], 201);
    }

    // Leer un solo producto por ID (C[R]UD)
    public function show($id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['mensaje' => 'Producto no encontrado'], 404);
        }

        return response()->json($producto, 200);
    }

    // Actualizar un producto (CR[U]D)
    public function update(Request $request, $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['mensaje' => 'Producto no encontrado'], 404);
        }

        $request->validate([
            'codigo' => 'string|unique:productos,codigo,' . $producto->id,
            'nombre' => 'string',
            'precio' => 'numeric|min:0',
            'porcentaje_impuesto' => 'numeric|min:0'
        ]);

        $producto->update($request->all());

        return response()->json([
            'mensaje' => 'Producto actualizado con éxito',
            'producto' => $producto
        ], 200);
    }

    // Eliminar un producto (CRU[D])
    public function destroy($id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['mensaje' => 'Producto no encontrado'], 404);
        }

        $producto->delete();

        return response()->json(['mensaje' => 'Producto eliminado con éxito'], 200);
    }
}