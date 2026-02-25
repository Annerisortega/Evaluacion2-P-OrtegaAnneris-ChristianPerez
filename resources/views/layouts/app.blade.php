<!DOCTYPE html>
<html>
<head>
    <title>Sistema Tienda</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }
        nav a {
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .success {
            color: green;
        }
        .error {
            color: red;
        }
        button {
            padding: 5px 10px;
        }
    </style>
</head>
<body>

<h1>Sistema Tienda</h1>

<nav>
    <a href="{{ route('categorias.index') }}">Categorías</a>
    <a href="{{ route('productos.index') }}">Productos</a>
</nav>

<hr>

@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

@yield('content')

</body>
</html>
