<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(10); // bukan get()

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
        ]);

        Product::created([
            'nama' => $request->nama,
            'harga'=> $request->harga,
            'deskripsi' => $request->deskripsi

        ]);

        return redirect()->route('products.index')->with('success', 'Add Product Success');
    }
}
