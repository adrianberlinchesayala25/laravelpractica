<?php

namespace App\Http\Controllers;

use App\Models\Producto_ABA;

class Producto_ABA_Controller extends Controller
{
    // Mostrar listado de productos
    public function index()
    {
        $productos = Producto_ABA::all();
        return view('productos.index', compact('productos'));
    }

    // Mostrar detalle de un producto
    public function show($id)
    {
        $producto = Producto_ABA::findOrFail($id);
        return view('productos.show', compact('producto'));
    }

    // Crear productos de ejemplo
    public function create()
    {
        $producto1 = new Producto_ABA();
        $producto1->nombre = "Portátil HP";
        $producto1->descripcion = "Portátil para trabajar y estudiar";
        $producto1->precio = 599.99;
        $producto1->stock = 10;
        $producto1->save();

        $producto2 = new Producto_ABA();
        $producto2->nombre = "Monitor LG 24";
        $producto2->descripcion = "Monitor Full HD";
        $producto2->precio = 149.99;
        $producto2->stock = 15;
        $producto2->save();

        $producto3 = new Producto_ABA();
        $producto3->nombre = "Teclado Logitech";
        $producto3->descripcion = "Teclado inalámbrico";
        $producto3->precio = 29.99;
        $producto3->stock = 25;
        $producto3->save();

        $producto4 = new Producto_ABA();
        $producto4->nombre = "Ratón Wireless";
        $producto4->descripcion = "Ratón ergonómico";
        $producto4->precio = 19.99;
        $producto4->stock = 30;
        $producto4->save();

        $producto5 = new Producto_ABA();
        $producto5->nombre = "Disco Duro 1TB";
        $producto5->descripcion = "Almacenamiento externo";
        $producto5->precio = 59.99;
        $producto5->stock = 20;
        $producto5->save();

        return "Productos creados correctamente";
    }
}
