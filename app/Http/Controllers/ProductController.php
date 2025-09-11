<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('precio', 'asc')->get();
        return view('product.index')->with('products', $products);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $new_product = new Product;
        $new_product->nombre = $request->input('nombre');
        $new_product->precio = $request->input('precio');
        $new_product->stocks = $request->input('stocks');
        $new_product->save();

        $request->session()->flash('status', 'Producto creado exitosamente!');
        return to_route('product.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $item)
    {
        return view('product.show')->with('product', $item);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $item)
    {
        return view('product.edit')->with('product', $item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $item)
    {
        $product = $item;
        $product->nombre = $request->input('nombre');
        $product->precio = $request->input('precio');
        $product->stocks = $request->input('stocks');

        $product->save();

        $request->session()->flash('status', 'Producto Actualizado Correctamente');
        return to_route('product.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Product $item)
    {
        Product::destroy($item->id);
        $request->session()->flash('status', 'Producto Eliminado Correctamente');
        return to_route('product.index');
    }
}
