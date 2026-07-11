<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //index
        $products = Product::with('creator')->latest()->get();

    return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //create
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //store
        $request->validate([
        'name' => 'required',
        'unit' => 'required',
        'purchase_price' => 'required|numeric',
        'selling_price' => 'required|numeric',
        'stock' => 'required|numeric',
        'barcode' => 'nullable|string|max:50|unique:products,barcode',
    ]);

    Product::create($request->all());

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //edit
         return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //update
         $request->validate([
        'name' => 'required',
        'unit' => 'required',
        'purchase_price' => 'required|numeric',
        'selling_price' => 'required|numeric',
        'stock' => 'required|numeric',
        'barcode' => 'nullable|string|max:50|unique:products,barcode,' . $product->id,
    ]);

    $product->update($request->all());

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Produk berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //hapus
         $product->delete();

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Produk berhasil dihapus');
    }
}
