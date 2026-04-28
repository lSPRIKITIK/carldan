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
        $request->validate([
            'ProductName' => 'required|string|max:100',
            'ProductType' => 'required|string|max:50',
            'Price' => 'required|numeric',
            'materials' => 'required|array',
            'quantities' => 'required|array',
        ]);

        $product = Product::create([
            'ProductName' => $request->ProductName,
            'ProductType' => $request->ProductType,
            'Price' => $request->Price,
        ]);

        $syncData = [];
        for ($i = 0; $i < count($request->materials); $i++) {
            if (!empty($request->materials[$i]) && !empty($request->quantities[$i])) {
                
                $syncData[$request->materials[$i]] = ['RequiredQuantity' => $request->quantities[$i]];
            }
        }

        $product->materials()->sync($syncData);

        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ProductName' => 'required|string|max:100',
            'ProductType' => 'required|string|max:50',
            'Price' => 'required|numeric',
            'materials' => 'required|array',
            'quantities' => 'required|array',
        ]);

        $product = Product::findOrFail($id);
        
        $product->update([
            'ProductName' => $request->ProductName,
            'ProductType' => $request->ProductType,
            'Price' => $request->Price,
        ]);

        $syncData = [];
        for ($i = 0; $i < count($request->materials); $i++) {
            if (!empty($request->materials[$i]) && !empty($request->quantities[$i])) {
                $syncData[$request->materials[$i]] = ['RequiredQuantity' => $request->quantities[$i]];
            }
        }

        $product->materials()->sync($syncData);

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $materials = Material::all();
        return view('products.edit', compact('product', 'materials'));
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