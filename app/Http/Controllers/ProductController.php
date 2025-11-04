<?php

namespace App\Http\Controllers; // <-- SỬA LẠI NAMESPACE CHO ĐÚNG

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Hiển thị TẤT CẢ sản phẩm (cho khách hàng)
     */
    public function index()
    {
        $viewData = [];
        $viewData["title"] = "Products - Online Store";
        $viewData["subtitle"] = "Danh sách sản phẩm.";
        $viewData["products"] = Product::all();
        
        // KHÔNG CẦN $categories ở đây
        
        return view('product.index')->with("viewData", $viewData);
    }

    /**
     * Hiển thị 1 sản phẩm (cho khách hàng)
     */
    public function show($id)
    {
        $viewData = [];
        $product = Product::findOrFail($id);
        $viewData["title"] = $product->getName() . " - Online Store";
        $viewData["subtitle"] = $product->getName() . " – Thông tin sản phẩm.";
        $viewData["product"] = $product;
        return view('product.show')->with("viewData", $viewData);
    }
    
    // Hàm create() và store() có thể bạn không cần ở file public này,
    // trừ khi bạn cho phép người dùng tự đăng sản phẩm.
    // Nếu hàm store() bạn dán vào là của Admin, hãy XÓA nó khỏi file này.
}