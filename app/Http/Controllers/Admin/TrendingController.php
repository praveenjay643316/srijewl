<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trending;



class TrendingController extends Controller
{
    public function index()
    {
        $trendings = Trending::all();
        return view('admin.trending.index', compact('trendings'));
    }

    public function create()
    {
        return view('admin.trending.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'image_path' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image_path')) {
        $file = $request->file('image_path');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/trendings'), $filename);
        $validated['image_path'] = 'uploads/trendings/' . $filename;
    }

    Trending::create($validated);

    return redirect()->route('trendings.index')->with('success', 'Trending created successfully.');
}


    public function edit(Trending $trending)
    {
        return view('admin.trending.edit', compact('trending'));
    }

    public function update(Request $request, Trending $trending)
{
    $validated = $request->validate([
        'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image_path')) {
        $file = $request->file('image_path');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/trendings'), $filename);
        $validated['image_path'] = 'uploads/trendings/' . $filename;
    }

    $trending->update($validated);

    return redirect()->route('trendings.index')->with('success', 'Trending updated successfully.');
}


    public function destroy(Trending $trending)
    {
        $trending->delete();

        return redirect()->route('trendings.index')->with('success', 'Trending deleted successfully.');
    }
}

