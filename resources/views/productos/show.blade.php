@extends('layouts.app')

@section('title', 'Detalle del Producto')

@section('content')
<style>
    .detalle-container {
        background: white;
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        max-width: 800px;
        margin: 0 auto;
    }
    
    .detalle-header {
        border-bottom: 3px solid #667eea;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }
    
    .detalle-header h2 {
        color: #333;
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 15px;
    }
    
    .btn-volver {
        display: inline-block;
        color: #667eea;
        text-decoration: none;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    
    .btn-volver:hover {
        background: #f0f0ff;
        transform: translateX(-5px);
    }
    
    .producto-titulo {
        color: #667eea;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 30px;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .info-card {
        background: linear-gradient(135deg, #f8f9ff 0%, #e8ecff 100%);
        padding: 20px;
        border-radius: 10px;
        border-left: 4px solid #667eea;
    }
    
    .info-label {
        font-size: 13px;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        font-weight: 600;
    }
    
    .info-value {
        font-size: 22px;
        color: #333;
        font-weight: 700;
    }
    
    .precio-value {
        color: #28a745;
    }
    
    .stock-value {
        color: #2196F3;
    }
    
    .descripcion-section {
        background: #f9f9f9;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 25px;
    }
    
    .descripcion-section h4 {
        color: #555;
        margin-bottom: 12px;
        font-size: 16px;
        font-weight: 600;
    }
    
    .descripcion-text {
        color: #666;
        line-height: 1.6;
        font-size: 15px;
    }
    
    .badge-disponible {
        display: inline-block;
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 16px;
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
    }
    
    .badge-agotado {
        display: inline-block;
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 16px;
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
    }
</style>

<div class="detalle-container">
    <div class="detalle-header">
        <h2>Detalle del Producto</h2>
        <a href="{{ route('productos.index') }}" class="btn-volver">← Volver al listado</a>
    </div>
    
    <h3 class="producto-titulo">{{ $producto->nombre }}</h3>
    
    <div class="info-grid">
        <div class="info-card">
            <div class="info-label">ID del Producto</div>
            <div class="info-value">{{ $producto->id }}</div>
        </div>
        
        <div class="info-card">
            <div class="info-label">Precio</div>
            <div class="info-value precio-value">{{ $producto->precio }} €</div>
        </div>
        
        <div class="info-card">
            <div class="info-label">Stock Disponible</div>
            <div class="info-value stock-value">{{ $producto->stock }} unidades</div>
        </div>
    </div>
    
    <div class="descripcion-section">
        <h4>Descripción</h4>
        <p class="descripcion-text">{{ $producto->descripcion }}</p>
    </div>
    
    <div style="text-align: center; margin-top: 30px;">
        @if($producto->stock > 0)
            <span class="badge-disponible">✓ Producto Disponible</span>
        @else
            <span class="badge-agotado">✗ Producto Agotado</span>
        @endif
    </div>
</div>
@endsection
