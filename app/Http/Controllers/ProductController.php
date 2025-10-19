<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
    $product = Product::all();
    return view('backend.products', compact('product'));
    }
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('backend.product.show', compact('product'));
    }
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route("product")->with("message", "Deleted successfully");
    }
    public function create()
    {
        $category = Category::all();
        return view("backend.product.create",compact('category'));
    }
    public function store(Request $request)
    {

        Product::create([
            // "id" =>$request->id,
            "name" =>$request->name,
            "description" =>$request->description,
            "price" =>$request->price,
            "category_id" =>$request->category_id,
        ]);
        return redirect()->route("product")->with("message", "Creeted successfully");
    }


    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $category = Category::all();
        return view('backend.product.edit',["result" => $product], compact('category'));
    }
    public function update(Request $request)
    {
        $old_id = $request->old_id;
        $product = Product::findOrFail(id: $old_id);
        $product->update([
            "name" => $request->name,
            "description" => htmlspecialchars($request->description, ENT_QUOTES, 'UTF-8'),
            "price" => $request->price,
            "category_id" =>$request->category_id,
        ]);
        return redirect()->route("product")->with("message", "updated successfuly");

    }
}
