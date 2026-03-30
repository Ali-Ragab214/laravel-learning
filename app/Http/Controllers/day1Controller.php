<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class day1Controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $path = public_path('products.json');
    $json = file_get_contents($path);
    $products = json_decode($json, true);

    return view('products', compact('products'));
}
    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    //product/create to add new product
    public function store(Request $request)
    {
    $path = public_path('products.json');

    $products = json_decode(file_get_contents($path), true);


    $products[] = [
        "id" => count($products) + 1,
        "name" => $request->name,
        "category" => $request->category,
        "price" => $request->price,
        "stock" => $request->stock,
        "rating" => $request->rating,
        "description" => $request->description,
        "image" => $request->image,
        "created_at" => now()->toDateString()
    ];

    

    file_put_contents($path, json_encode($products, JSON_PRETTY_PRINT));

    return "Saved successfully";
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
