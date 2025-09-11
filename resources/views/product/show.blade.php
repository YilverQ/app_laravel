@extends('product.layout')

@section('title', 'Ver Producto')

@section('content')
	<h2>Ver Producto</h2>

	<article>
		<h3>{{ $product->nombre }}</h3>
		<p>{{ $product->precio }}</p>
		<p>{{ $product->stocks }}</p>
	</article>

	<a href="{{ route('product.index') }}">Volver al inicio</a>
@endsection