<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Log;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subcategories = Subcategory::with('category')->get();
        return view('admin.subcategories.index', compact('subcategories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.subcategories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        \Log::info('Store method called', ['request' => $request->all()]);
    
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
    
        try {
            \Log::info('Validation passed', ['validatedData' => $validatedData]);
    
            $data = [
                'name' => $validatedData['name'],
                'category_id' => $validatedData['category_id'],
            ];
    
            if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/subcategories'), $filename);
            $data['image'] = 'uploads/subcategories/' . $filename;
        }
            $subcategory = Subcategory::create($data);
    
            \Log::info('Subcategory created successfully', ['subcategory' => $subcategory]);
    
            return redirect()->route('subcategories.index')->with('success', 'Subcategory created successfully.');
        } catch (\Exception $e) {
            \Log::error('Subcategory Store Error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to create subcategory. Please try again.');
        }
    }

    public function edit($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::all();
        return view('admin.subcategories.edit', compact('subcategory', 'categories'));
    }

    public function update(Request $request, Subcategory $subcategory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $subcategory->name = $request->name;
        $subcategory->category_id = $request->category_id;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($subcategory->image && file_exists(public_path($subcategory->image))) {
                unlink(public_path($subcategory->image));
            }

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/subcategories'), $filename);
            $subcategory->image = 'uploads/subcategories/' . $filename;
        }

        $subcategory->save();

        return redirect()->route('subcategories.index')->with('success', 'Subcategory updated successfully');
    }

    public function show($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::all();
        return view('admin.subcategories.show', compact('subcategory', 'categories'));
    }

    public function destroy($id)
    {
        $subcategory = Subcategory::findOrFail($id);

        // Delete image if exists
        if ($subcategory->image && file_exists(public_path($subcategory->image))) {
            unlink(public_path($subcategory->image));
        }

        $subcategory->delete();

        return redirect()->route('subcategories.index')->with('success', 'Subcategory deleted successfully.');
    }
}
