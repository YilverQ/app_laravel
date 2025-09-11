@extends('product.layout')

@section('title', 'Crear Producto')

@section('content')
	<h2>Crea un producto nuevo</h2>
	<form action="{{ route('product.store') }}" method="POST">
		@csrf

		<label>Nombre del Producto</label>
		<input type="text" name="nombre" required>

		<label>Precio del Producto</label>
		<input type="number" step="0.1" name="precio" required>

		<label>Stocks del Producto</label>
		<input type="number" name="stocks" required>

		<input type="submit" value="Crear Producto">
	</form>
@endsection