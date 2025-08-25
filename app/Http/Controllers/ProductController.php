<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{



    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
    $query = Product::query();

    // Search by name
    if ($request->has('search') && $request->search != '') {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter by category
    if ($request->has('category') && $request->category != '') {
        $query->where('category_name', $request->category);
    }

    $products = $query->paginate(10);

    $categories = Product::select('category_name')
                         ->distinct()
                         ->pluck('category_name');

    return view('products.index', compact('products', 'categories'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    return view('products.create');
    }




    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
    $data = $request->validate([
    'name' => 'required',
    'description' => 'nullable',
    'price' => 'required|numeric',
    'category_name' => 'required',
    'image' => 'nullable|image|max:2048',
]);

    if ($request->hasFile('image')) {
        $imageName = time().'_'.$request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images/products'), $imageName);
        $data['image'] = 'images/products/'.$imageName;
    }

    Product::create($data);

    return redirect()->route('products.index')->with('success', 'Product added!');

    }




    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
    return view('products.show', compact('product'));
    }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
    return view('products.edit', compact('product'));
    }




    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'category_name' => 'required|string|max:255',
    ]);

    $product->update($request->all());

    return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
    $product->delete();

    return redirect()->route('products.index')->with('success', 'Product has been deleted.');
    }





}
