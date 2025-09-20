<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all(); // atau: Product::latest()->paginate(10);

        return view('pages.admin.product.index', compact('products'));
    }
}
