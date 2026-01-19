@extends('layout.title')

@section('content')
<h1>Listado de Ingredientes</h1>

@if(session('success'))
    <div>
        {{ session('success') }}
    </div>
@endif

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th colspan="2">Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($ingredientes as $ingrediente)
            <tr>
                <td>
                    <a href="{{ route('ingredientes.showOneIngredientes', $ingrediente->id) }}">
                        {{ $ingrediente->nombre }}
                    </a>
                </td>
                <td>
                    <a href="{{ route('ingredientes.edit', $ingrediente->id) }}">Editar</a>
                </td>
                <td>
                    <a href="{{ route('ingredientes.confirmDelete', $ingrediente) }}">Eliminar</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection