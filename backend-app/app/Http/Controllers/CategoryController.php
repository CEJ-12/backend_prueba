<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::all();

        return response()->json([
            "success" => true,
            "message"=> "lista de categorias",
            "data"=> $categories,
        ]);
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
       $validated = $request->validate([
        'name' => 'required|max:80'
       ]);
       $categoria = Category::create($validated);

       return response()->json([
            "success" => true,
            "message"=> "categoria agregada",
            "data"=> $categoria,
        ]);

    }

    public function show(Category $categorium)
    {
        return response()->json([
            "success" => true,
            "message"=> "categoria enviada",
            "data"=> $categorium,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $categorium)
    {
       $validated = $request->validate([
        'name' => 'required|max:80'
       ]);
       $categorium->update($validated);

       return response()->json([
            "success" => true,
            "message"=> "categoria actualizada",
            "data"=> $categorium,
        ]); 
    }


    public function destroy(Category $categorium)
    {
        $categorium->delete();
        return response()->json([
            "success" => true,
            "message"=> "categoria eliminada",
        ]); 
    }
}
