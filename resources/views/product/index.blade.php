@extends('product.layout')

@section('title', 'Lista de productos')

@section('content')
	@if(session('status'))
	    <div class="alert alert-success">
	        {{ session('status') }}
	    </div>
	@endif

	<img src="{{ asset('img/wallpaper.jpg') }}" class="img-wallpaper">

	<h2>Lista de Productos en mi Tienda</h2>

	<div class="box-caja-producto">
		@foreach($products as $product)
			<article class="caja-producto">
				<h2>{{ $product->nombre }}</h2>
				<h4>Precio: {{ $product->precio }} </h4>
				<h4>Stock: {{ $product->stocks }}</h4>
				<ul>
					<li><a href="{{ route('product.show', $product) }}">Mostrar Producto</a></li>
					<li><a href="{{ route('product.edit', $product) }}">Editar Producto</a></li>
					<form action="{{ route('product.destroy', $product) }}" method="POST">
						@csrf
						@method('DELETE')
						<button>Eliminar Producto</button>
					</form>
				</ul>
			</article>
		@endforeach
	</div>
@endsection