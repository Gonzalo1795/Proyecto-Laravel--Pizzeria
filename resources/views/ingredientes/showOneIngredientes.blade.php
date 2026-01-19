@extends('layout.title')

@section('content')
<h1>{{ $ingrediente->nombre }}</h1>

<p>ID del ingrediente: {{ $ingrediente->id }}</p>

<a href="{{ route('ingredientes.showAllIngredientes') }}">Volver al listado</a>
@endsection 