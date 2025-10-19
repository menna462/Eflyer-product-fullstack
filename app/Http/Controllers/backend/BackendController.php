<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class BackendController extends Controller
{
    public function admin(){
        $users = User::count();
        $product = Product::count();
        $category = Category::count();
        return view('backend.include.body',compact('users', 'product', 'category'));

    }
//     public function dashboard()
// {
//     $users = User::all();            // أو ممكن تكتفي بـ count()
//     $product = Product::all();
//     $category = Category::all();

//     return view('backend.include.body', compact('users', 'product', 'category'));
// }

}
