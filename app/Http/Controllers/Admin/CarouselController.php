<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Carousel;



class CarouselController extends Controller
{
    public function index()
    {
        $carousels = Carousel::all();
        return view('admin.carousel.index', compact('carousels'));
    }

    public function create()
    {
        return view('admin.carousel.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'image_path' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image_path')) {
        $file = $request->file('image_path');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/carousels'), $filename);
        $validated['image_path'] = 'uploads/carousels/' . $filename;
    }

    Carousel::create($validated);

    return redirect()->route('carousels.index')->with('success', 'Carousel created successfully.');
}


    public function edit(Carousel $carousel)
    {
        return view('admin.carousel.edit', compact('carousel'));
    }

    public function update(Request $request, Carousel $carousel)
{
    $validated = $request->validate([
        'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image_path')) {
        $file = $request->file('image_path');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/carousels'), $filename);
        $validated['image_path'] = 'uploads/carousels/' . $filename;
    }

    $carousel->update($validated);

    return redirect()->route('carousels.index')->with('success', 'Carousel updated successfully.');
}


    public function destroy(Carousel $carousel)
    {
        $carousel->delete();

        return redirect()->route('carousels.index')->with('success', 'Carousel deleted successfully.');
    }
}

