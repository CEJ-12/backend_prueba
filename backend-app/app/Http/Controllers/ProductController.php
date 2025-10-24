<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::all();

        return response()->json([
            "success" => true,
            "message"=> "lista de productos",
            "data"=> $products,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'category_id' => 'required',
        'name' => 'required|max:80',
        'description' => 'required',
        'price'=> 'required',
        'stock'=> 'required',
       ]);
       $product = Product::create($validated);

       return response()->json([
            "success" => true,
            "message"=> "producto agregada",
            "data"=> $product,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $producto)
    {
        $validated = $request->validate([
        'category_id' => 'required',
        'name' => 'required|max:80',
        'description' => 'required',
        'price'=> 'required',
        'stock'=> 'required',
       ]);

       $producto->update($validated);

       return response()->json([
            "success" => true,
            "message"=> "producto actualizada",
            "data"=> $producto,
        ]); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $producto)
    {
        $producto->delete();
        return response()->json([
            "success" => true,
            "message"=> "producto eliminado",
        ]);
    }
}
