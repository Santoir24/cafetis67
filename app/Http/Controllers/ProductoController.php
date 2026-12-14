<?php

namespace App\Http\Controllers;


class ProductoController extends Controller
{
    public function editar($id)
    {
        $producto = Producto::findOrFail($id);

        return view('editar', compact('producto'));
    }

    public function actualizar(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $producto->nombre = $request->nombre;
        $producto->precio = $request->precio;

        $producto->save();

        return redirect()->back();
    }
}