<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Producto_ABA_Controller;

/**
 * Rutas de la aplicación
 * Autor: ABA
 * Criterio 4c: Separación de responsabilidades mediante controladores
 */

// Ruta principal - Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

/**
 * Rutas para la gestión de productos
 * Utiliza el controlador Producto_ABA_Controller
 */

// Ruta para crear productos de ejemplo (ejecutar solo una vez)
Route::get('/productos/create', [Producto_ABA_Controller::class, 'create'])->name('productos.create');

// Ruta para mostrar el listado de todos los productos
Route::get('/productos', [Producto_ABA_Controller::class, 'index'])->name('productos.index');

// Ruta para mostrar el detalle de un producto específico
Route::get('/productos/{id}', [Producto_ABA_Controller::class, 'show'])->name('productos.show');
