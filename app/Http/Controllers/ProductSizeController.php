<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;

class ProductSizeController extends Controller
{
    public function index(Product $product)
    {
        $sizes = $product->sizes()->paginate(20);
        return view('product-sizes.index', compact('product', 'sizes'));
    }

    public function create(Product $product)
    {
        return view('product-sizes.create', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'size_label'     => 'required|string|max:20',
            'length'         => 'nullable|numeric|min:0',
            'width'          => 'nullable|numeric|min:0',
            'height'         => 'nullable|numeric|min:0',
            'unit'           => 'required|string|max:10',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_level'=> 'required|integer|min:0',
        ]);

        $product->sizes()->create($request->all());
        return redirect()->route('products.sizes.index', $product)->with('success', 'Size added successfully!');
    }

    public function edit(Product $product, ProductSize $size)
    {
        return view('product-sizes.edit', compact('product', 'size'));
    }

    public function update(Request $request, Product $product, ProductSize $size)
    {
        $request->validate([
            'size_label'     => 'required|string|max:20',
            'length'         => 'nullable|numeric|min:0',
            'width'          => 'nullable|numeric|min:0',
            'height'         => 'nullable|numeric|min:0',
            'unit'           => 'required|string|max:10',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_level'=> 'required|integer|min:0',
        ]);

        $size->update($request->all());
        return redirect()->route('products.sizes.index', $product)->with('success', 'Size updated successfully!');
    }

    public function destroy(Product $product, ProductSize $size)
    {
        $size->delete();
        return redirect()->route('products.sizes.index', $product)->with('success', 'Size deleted.');
    }

    public function show(Product $product, ProductSize $size) {}
}
