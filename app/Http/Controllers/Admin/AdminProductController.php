<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category; // <-- 1. THÊM DÒNG NÀY
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index()
    {
        $viewData = [];
        $viewData["title"] = "Admin Page - Products - Online Store";
        $viewData["products"] = Product::all();
        $categories = Category::all(); // Lấy categories
    
        // Gửi cả $viewData và $categories
        return view('admin.product.index')
                    ->with("viewData", $viewData)
                    ->with("categories", $categories);
    }
    public function store(Request $request)
    {
        // 3. SỬA LẠI: Validate TẤT CẢ các trường
        $validatedData = $request->validate([
            "name" => "required|max:255",
            "description" => "required",
            "price" => "required|numeric|gt:0",
            "category_id" => "required|exists:categories,id", // Thêm dòng này
            'image' => 'required|image|mimes:png,jpg,jpeg,webp', // Sửa 'image'
        ]);

        // 4. SỬA LẠI: Dùng Product::create (dễ hơn)
        // Xử lý upload ảnh
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $imagePath;
        }

        Product::create($validatedData); // Dùng $fillable trong Model

        return back()->with('success', 'Product created successfully!');
    }

    public function delete($id)
    {
        Product::destroy($id);
        return back();
    }

    public function edit($id)
    {
        $viewData = [];
        $viewData["title"] = "Admin Page - Edit Product - Online Store";
        $viewData["product"] = Product::findOrFail($id);
        
        // 5. THÊM: Cần categories cho form edit
        $viewData["categories"] = Category::all(); 
        
        return view('admin.product.edit')->with("viewData", $viewData);
    }

    public function update(Request $request, $id)
    {
        // 6. SỬA LẠI: Validate đầy đủ, 'image' có thể null
        $validatedData = $request->validate([
            "name" => "required|max:255",
            "description" => "required",
            "price" => "required|numeric|gt:0",
            "category_id" => "required|exists:categories,id", // Thêm dòng này
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp',
        ]);

        $product = Product::findOrFail($id);

        // Xử lý ảnh (nếu có ảnh mới)
        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu cần
            // Storage::disk('public')->delete($product->image); 
            
            $imagePath = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $imagePath;
        }

        $product->update($validatedData); // Cập nhật hàng loạt

        return redirect()->route('admin.product.index')->with('success', 'Product updated successfully!');
    }
}