<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric'
        ]);

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product Added Successfully'
        ]);
    }

    public function edit($id)
    {
        return response()->json(Product::find($id));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric'
        ]);

        Product::find($id)->update([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product Updated Successfully'
        ]);
    }

    public function destroy($id)
    {
        Product::find($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Product Deleted Successfully'
        ]);
    }
}