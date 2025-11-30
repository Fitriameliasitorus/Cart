<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    // Halaman utama menampilkan semua produk dari DB
    public function index()
    {
        $products = Product::all(); // ambil semua produk dari database
        return view('products.index', compact('products'));
    }
}
