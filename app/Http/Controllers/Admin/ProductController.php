<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Display all products
    public function index()
    {
        $products = Product::with(['subcategory'])->get();
        return view('admin.products.index', compact('products'));
    }

    // Show form to create a product
    public function create()
    {
        $subcategories = Subcategory::all();
        return view('admin.products.create', compact('subcategories'));
    }

    // Store a new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'subcategory_id' => 'required|exists:subcategories,id',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/products'), $filename);
            $imagePath = 'uploads/products/'.$filename;
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'weight' => $request->weight,
            'image' => $imagePath,
            'subcategory_id' => $request->subcategory_id,
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    // Show form to edit a product
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $subcategories = Subcategory::all();
        return view('admin.products.edit', compact('product', 'subcategories'));
    }

    // Update a product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'subcategory_id' => 'required|exists:subcategories,id',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            $image = $request->file('image');
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/products'), $filename);
            $imagePath = 'uploads/products/'.$filename;
        }

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'weight' => $request->weight,
            'image' => $imagePath,
            'subcategory_id' => $request->subcategory_id,
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    // Show a single product
    public function show($id)
    {
        $product = Product::with(['subcategory'])->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    // Delete a product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
