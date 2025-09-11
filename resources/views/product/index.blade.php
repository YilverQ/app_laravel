@extends('product.layout')

@section('title', 'Lista de productos')

@section('content')
	@if(session('status'))
	    <div class="alert alert-success">
	        {{ session('status') }}
	    </div>
	@endif

	<h2>Lista de Productos en mi Tienda</h2>

	@foreach($products as $product)
		<article>
			<h2>{{ $product->nombre }}</h2>
			<h4>Precio: {{ $product->precio }} </h4>
			<h4>Stock: {{ $product->stocks }}</h4>
		</article>
	@endforeach
@endsection