<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>@yield('title', 'Inicio de mi página web')</title>

	<link rel="stylesheet" type="text/css" href="{{ asset('css/estilos.css') }}">
	@yield('estilos')
</head>
<body>
	<header>
		<h1>Products</h1>
		<a href="{{ route('product.index') }}">Inicio</a>
		<a href="{{ route('product.create') }}">Crear Producto</a>
	</header>

	@yield('content')

	<footer>
		<p>Página creada por el CENAMEC</p>
		<p>Software Libre</p>
	</footer>


</body>
</html>