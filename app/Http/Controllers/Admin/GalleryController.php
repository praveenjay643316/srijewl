<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;



class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::all();
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'image_path' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image_path')) {
        $file = $request->file('image_path');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/galleries'), $filename);
        $validated['image_path'] = 'uploads/galleries/' . $filename;
    }

    Gallery::create($validated);

    return redirect()->route('galleries.index')->with('success', 'Gallery created successfully.');
}


    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
{
    $validated = $request->validate([
        'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image_path')) {
        $file = $request->file('image_path');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/galleries'), $filename);
        $validated['image_path'] = 'uploads/galleries/' . $filename;
    }

    $gallery->update($validated);

    return redirect()->route('galleries.index')->with('success', 'Gallery updated successfully.');
}


    public function destroy(Gallery $gallery)
    {
        $gallery->delete();

        return redirect()->route('galleries.index')->with('success', 'Gallery deleted successfully.');
    }
}

