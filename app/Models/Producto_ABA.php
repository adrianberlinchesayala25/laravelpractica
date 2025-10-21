<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto_ABA extends Model
{
    protected $table = 'productos_aba';
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock'
    ];
}
