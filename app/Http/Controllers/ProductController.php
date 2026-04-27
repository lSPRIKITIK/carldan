<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Notice this is now singular 'material'
        $products = Product::with('material')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $materials = Material::all();
        return view('products.create', compact('materials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ProductName' => 'required|string|max:100',
            'ProductType' => 'required|string|max:50',
            'Price' => 'required|numeric',
            'MaterialID' => 'required|integer|exists:materials,Material_ID',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $materials = Material::all();
        return view('products.edit', compact('product', 'materials'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'ProductName' => 'required|string|max:100',
            'ProductType' => 'required|string|max:50',
            'Price' => 'required|numeric',
            'MaterialID' => 'required|integer|exists:materials,Material_ID',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $hasOrders = \App\Models\Order::where('ProductID', $id)->exists();

        if ($hasOrders) {
            return redirect()->route('products.index')->with('error', 'Cannot delete this product because it is already linked to existing sales orders.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}