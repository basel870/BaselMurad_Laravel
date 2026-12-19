<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\Product;
use App\Models\Admin\Category;

class FrontController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::all();
        $categories = Category::all();

        if ($request->category_id == 'all' || $request->category_id == null)
            $products = Product::all();

        else
            $products = Product::where('category_id', $request->category_id)->get();

        return view('home.index', compact('products', 'categories'));
    }
}
