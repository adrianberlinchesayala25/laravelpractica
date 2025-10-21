@extends('layouts.app')

@section('title', 'Inicio - ABA')

@section('content')
<style>
    .menu-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 400px;
        background: white;
        padding: 60px 40px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        max-width: 500px;
        margin: 40px auto;
    }
    
    .menu-container h2 {
        font-size: 28px;
        color: #333;
        margin-bottom: 40px;
        text-align: center;
    }
    
    .btn-menu {
        display: block;
        width: 280px;
        padding: 18px 30px;
        margin: 15px 0;
        font-size: 18px;
        font-weight: 500;
        text-align: center;
        text-decoration: none;
        color: white;
        border-radius: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }
    
    .btn-crear {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .btn-crear:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
    }
    
    .btn-listado {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .btn-listado:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(245, 87, 108, 0.4);
    }
</style>

<div class="menu-container">
    <h2>Sistema de Productos ABA</h2>
    
    <a href="/productos/create" class="btn-menu btn-crear">
        Crear Productos
    </a>
    
    <a href="/productos" class="btn-menu btn-listado">
        Ver Listado
    </a>
</div>
@endsection
