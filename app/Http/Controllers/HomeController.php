<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
class HomeController extends Controller
{
    public function index()
    {
        $viewData =[];
        $viewData["title"] = "Trang chủ";
        $viewData["subtitle"] = "Đây là trang chủ";
        $viewData["products"] = Product::all();
        return view("home.index")->with("viewData",$viewData);
    }
    public function about()
    {
        $viewData =[];
        $viewData["title"] = "Trang about";
        $viewData["subtitle"]= "Giới thiệu";
        $viewData["description"] = "Đây là trang giới thiệu";
        $viewData["author"]= "Phát triển bởi: uia";
        return view("home.about")->with("viewData",$viewData);
    }
}