<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class FrontendCategoryController extends Controller
{

    public function show($id)
{
    $category = Category::with('products.images')->findOrFail($id); // افترضنا في علاقة products
    $categories = Category::all();
    return view('include.categoryproduct', compact('category','categories'));
}
}
