@extends('layouts.app')

@section('title', 'Listado de Productos')

@section('content')
<style>
    .productos-container {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }
    
    .productos-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 3px solid #667eea;
    }
    
    .productos-header h2 {
        color: #333;
        font-size: 28px;
        font-weight: 600;
    }
    
    .tabla-productos {
        width: 100%;
        border-collapse: collapse;
        background: white;
        overflow: hidden;
        border-radius: 8px;
    }
    
    .tabla-productos thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .tabla-productos thead th {
        padding: 18px;
        text-align: left;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: 0.5px;
    }
    
    .tabla-productos tbody tr {
        border-bottom: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }
    
    .tabla-productos tbody tr:hover {
        background-color: #f8f9ff;
        transform: scale(1.01);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .tabla-productos tbody tr:last-child {
        border-bottom: none;
    }
    
    .tabla-productos tbody td {
        padding: 16px 18px;
        color: #555;
        font-size: 15px;
    }
    
    .tabla-productos tbody td:first-child {
        font-weight: 600;
        color: #667eea;
    }
    
    .precio {
        color: #28a745;
        font-weight: 600;
    }
    
    .stock {
        color: #2196F3;
        font-weight: 600;
    }
    
    .btn-detalle {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .btn-detalle:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }
    
    .sin-productos {
        text-align: center;
        padding: 60px;
        color: #999;
    }
</style>

<div class="productos-container">
    <div class="productos-header">
        <h2>Listado de Productos</h2>
    </div>
    
    @if($productos->count() > 0)
        <table class="tabla-productos">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td class="precio">{{ $producto->precio }} €</td>
                        <td class="stock">{{ $producto->stock }} uds</td>
                        <td>
                            <a href="{{ route('productos.show', $producto->id) }}" class="btn-detalle">
                                Ver detalle
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="sin-productos">
            <h3>No hay productos disponibles</h3>
        </div>
    @endif
</div>
@endsection
