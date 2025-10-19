<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
{
    $query = $request->input('query'); // الكلمة اللي المستخدم كتبها

    $products = Product::where('name', 'like', "%$query%")->get(); // بحث بالاسم

    return view('frontend.search_results', compact('products', 'query'));
}
}
