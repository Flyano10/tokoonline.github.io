<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = \Modules\Shop\Entities\Product::paginate(12);
        $categories = []; // Dummy, bisa diisi kategori asli jika ada
        $sortingOptions = [];
        $sortingQuery = null;
        return view('themes.indotoko.products.index', compact('products', 'categories', 'sortingOptions', 'sortingQuery'));
    }
} 