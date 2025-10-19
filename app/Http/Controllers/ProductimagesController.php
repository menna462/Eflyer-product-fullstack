<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Productimages;
use Illuminate\Http\Request;

class ProductimagesController extends Controller
{
    public function index()
    {
    $productimg = Productimages::all();
    return view('backend.productimg', compact('productimg'));
    }

  public function create()
  {
      $products = Product::all();
      return view("backend.productimg.create",compact('products'));
  }
  public function destroy(string $id)
    {
        $productimg = Productimages::findOrFail($id);
        $productimg->delete();
        return redirect()->route("productimages")->with("message", "Deleted successfully");
    }
    public function store(Request $request)
{
    // Validate input
    $request->validate([
        'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'product_id' => 'required|exists:products,id',
    ]);

    // Check if images uploaded
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('imges/products/'), $imageName);

            Productimages::create([
                'product_id' => $request->product_id,
                'image_path' => $imageName,
            ]);
        }
    }

    return redirect()->route('productimages')->with('message', 'Images uploaded successfully!');
}

public function edit(string $id)
    {
        $productimg = Productimages::findOrFail($id); // جلب الصورة المحددة بناءً على الـ id
        $products = Product::all();  // جلب جميع المنتجات

        return view("backend.productimg.edit",["result" => $productimg], compact( 'products'));
    }

    public function update(Request $request)
    {
        $old_id = $request->old_id;
        $productimg = Productimages::findOrFail($old_id);

        // التحقق إذا كان فيه صورة جديدة مرفوعة
        if ($request->hasFile("image_path")) {
            // حذف الصورة القديمة لو كانت موجودة (اختياري)
            if ($productimg->image_path && file_exists(public_path('imges/products/' . $productimg->image_path))) {
                unlink(public_path('imges/products/' . $productimg->image_path));
            }

            // حفظ الصورة الجديدة
            $image = $request->file("image_path"); // استخدم file() لاستقبال الملف
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('imges/products/'), $imageName);

            // تحديث اسم الصورة في قاعدة البيانات
            $productimg->update([
                "product_id" => $request->product_id,
                "image_path" => $imageName,
            ]);
        } else {
            // لو مفيش صورة جديدة، هنحتفظ بالصورة القديمة واسم المنتج بس
            $productimg->update([
                "product_id" => $request->product_id,
            ]);
        }

        return redirect()->route("productimages")->with("message", "updated successfuly");
    }
}
