@extends('layout.title')

@section('content')
<h1>Listado de Pizzas</h1>

@if(session('success'))
<div>
    {{ session('success') }}
</div>
@endif

<table>
    <thead>
        <tr>
            <th>Pizza</th>
            <th>Precio</th>
            <th colspan="2">Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($pizzas as $pizza)
        <tr>
            <td>
                <a href="{{ route('pizzas.showOnePizza', $pizza->id) }}">
                    {{ $pizza->nombre }}
                </a>
            </td>
            <td>{{ $pizza->precio }}</td>
            <td><a href="{{ route('pizzas.edit', $pizza->id) }}">Editar</a></td>
            <td><a href="{{ route('pizzas.confirmDelete', $pizza) }}">Eliminar</a></td>
        </tr>
    @endforeach    
    </tbody>
</table>
@endsection