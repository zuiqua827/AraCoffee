<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category', 'all');
        $products = Product::byCategory($category)->orderBy('sort_order')->get();
        return view('pages.product', compact('products', 'category'));
    }
}
