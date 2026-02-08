<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Menu;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = Menu::all(); // to populate menu_id dropdown
        return view('admin.categories.create', compact('menus'));
    }

    /**
     * Store a newly created resource in public/uploads/categories.
     */
    public function store(Request $request)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $data = $request->only('name', 'status');

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

        // Move image to public/uploads/categories
        $image->move(public_path('uploads/categories'), $filename);

        // Save relative path in DB
        $data['image'] = 'uploads/categories/' . $filename;
    }

    Category::create($data);

    return redirect()->route('categories.index')->with('success', 'Category created successfully!');
}


    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $menus = Menu::all();
        return view('admin.categories.edit', compact('category', 'menus'));
    }

    /**
     * Update the specified resource in public/uploads/categories.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $category = Category::findOrFail($id);

        $category->name = $request->name;
        $category->status = $request->status;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($category->image && file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/categories'), $filename);
            $category->image = 'uploads/categories/' . $filename;
        }

        $category->save();

        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }

    /**
     * Remove the specified resource and its image from public/uploads/categories.
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->image && file_exists(public_path($category->image))) {
            unlink(public_path($category->image));
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully!');
    }

    /**
     * Return categories with related menu data in JSON.
     */
    public function data()
{
    $categories = Category::latest()->get()->map(function ($cat) {
        $cat->image_url = $cat->image ? asset($cat->image) : null;
        return $cat;
    });

    return response()->json(['data' => $categories]);
}

}
