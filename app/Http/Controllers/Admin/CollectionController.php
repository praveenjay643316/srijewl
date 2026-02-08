<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Collection;
use Illuminate\Support\Facades\Log;

class CollectionController extends Controller
{
    public function index()
    {
                $collections = Collection::all();

        return view('admin.collections.index', compact('collections'));
    }

    public function create()
    {
        return view('admin.collections.create');
    }

    public function store(Request $request)
    {
        \Log::info('Store method called', ['request' => $request->all()]);
    
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
    
        try {
            \Log::info('Validation passed', ['validatedData' => $validatedData]);
    
            $data = [
                'name' => $validatedData['name'],
            ];
    
            if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/collections'), $filename);
            $data['image'] = 'uploads/collections/' . $filename;
        }
            $collection = Collection::create($data);
    
            \Log::info('Collection created successfully', ['collection' => $collection]);
    
            return redirect()->route('collections.index')->with('success', 'Collection created successfully.');
        } catch (\Exception $e) {
            \Log::error('Collection Store Error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to create collection. Please try again.');
        }
    }

    public function edit($id)
    {
        $collection = Collection::findOrFail($id);
        return view('admin.collections.edit', compact('collection'));
    }

    public function update(Request $request, Collection $collection)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $collection->name = $request->name;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($collection->image && file_exists(public_path($collection->image))) {
                unlink(public_path($collection->image));
            }

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/collections'), $filename);
            $collection->image = 'uploads/collections/' . $filename;
        }

        $collection->save();

        return redirect()->route('collections.index')->with('success', 'Collection updated successfully');
    }

    public function show($id)
    {
        $collection = Collection::findOrFail($id);
        $categories = Category::all();
        return view('admin.collections.show', compact('collection', 'categories'));
    }

    public function destroy($id)
    {
        $collection = Collection::findOrFail($id);

        // Delete image if exists
        if ($collection->image && file_exists(public_path($collection->image))) {
            unlink(public_path($collection->image));
        }

        $collection->delete();

        return redirect()->route('collections.index')->with('success', 'Collection deleted successfully.');
    }
}
