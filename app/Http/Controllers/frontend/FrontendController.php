<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class frontendController extends Controller
{
    public function index()
    {
        $product = Product::with('images')->get();
        $categories = Category::all();
        return view('welcome',compact('product','categories'));
    }
    public function about()
{
    $categories = Category::all();
    return view('include.about', compact('categories'));
}

public function contact()
{
    $categories = Category::all();
    return view('include.contact', compact('categories'));
}

}
