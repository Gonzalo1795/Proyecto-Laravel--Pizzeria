<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pizzería</title>
</head>
<body>
    <nav>
        <ul>
            <li><a href="{{ route('pizzas.showAllPizzas') }}">Listado de pizzas</a></li>
            <li><a href="{{ route('pizzas.createPizza') }}">Creación de pizza</a></li>
            <li><a href="{{ route('ingredientes.showAllIngredientes') }}">Listado de ingredientes</a></li>
            <li><a href="{{ route('ingredientes.create') }}">Creación de ingrediente</a></li>
        </ul>
    </nav>
    <hr>

    <main>
        @yield('content')
    </main>
</body>
</html>