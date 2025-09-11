@extends('product.layout')

@section('title', 'Editar Producto')

@section('content')
	<h2>Editar Producto</h2>

	<form action="{{ route('product.update', $product) }}" method="POST">
		@csrf
		@method('PUT')

		<label>Nombre del Producto</label>
		<input type="text" name="nombre" value="{{ $product->nombre }}" required>

		<label>Precio del Producto</label>
		<input type="number" step="0.1" name="precio" value="{{ $product->precio }}" required>

		<label>Stocks del Producto</label>
		<input type="number" name="stocks" value="{{ $product->stocks }}" required>

		<input type="submit" value="Editar Producto">
	</form>
@endsection