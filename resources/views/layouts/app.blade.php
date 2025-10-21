<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Productos ABA')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        header {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            color: white;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        header h1 {
            font-size: 32px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        nav {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(10px);
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        nav a {
            color: white;
            margin: 0 20px;
            text-decoration: none;
            font-size: 16px;
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        nav a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        main {
            padding: 30px 20px;
            max-width: 1200px;
            margin: 0 auto;
            min-height: calc(100vh - 200px);
        }
        
        footer {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.3);
        }
        
        footer p {
            font-size: 14px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <header>
        <h1>Sistema de Productos ABA</h1>
    </header>
    
    <nav>
        <a href="/">Inicio</a>
        <a href="{{ route('productos.index') }}">Listado de Productos</a>
    </nav>
    
    <main>
        @yield('content')
    </main>
    
    <footer>
        <p>© 2025 ABA - Actividad Evaluable Laravel</p>
    </footer>
</body>
</html>
