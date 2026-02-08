<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MetalPrice;

class MetalPriceController extends Controller
{
    /**
     * Display a listing of metal prices.
     */
    public function index()
    {
        $metals = MetalPrice::orderBy('id', 'desc')->get();
        return view('admin.metals.index', compact('metals'));
    }

    /**
     * Show the form for creating a new metal price.
     */
    public function create()
    {
        return view('admin.metals.create');
    }

    /**
     * Store a newly created metal price in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'metal_name' => 'required|string|max:255',
            'price_per_gram' => 'required|numeric|min:0',
            'unit' => 'required|string|max:20',
        ]);

        MetalPrice::create([
            'metal_name' => $request->metal_name,
            'price_per_gram' => $request->price_per_gram,
            'unit' => $request->unit,
        ]);

        return redirect()->route('metals.index')->with('success', 'Metal price added successfully.');
    }

    /**
     * Show the form for editing the specified metal price.
     */
    public function edit($id)
    {
        $metal = MetalPrice::findOrFail($id);
        return view('admin.metals.edit', compact('metal'));
    }

    /**
     * Update the specified metal price in storage.
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'metal_name' => 'required|string|max:255',
        'price_per_gram' => 'required|numeric|min:0',
        // ❌ unit removed as you requested
    ]);

    $metal = MetalPrice::findOrFail($id);

    $metal->update([
        'metal_name' => $request->metal_name,
        'price_per_gram' => $request->price_per_gram,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Metal price updated successfully'
    ]);
}


    /**
     * Remove the specified metal price from storage.
     */
    public function destroy($id)
    {
        $metal = MetalPrice::findOrFail($id);
        $metal->delete();

        return redirect()->route('metals.index')->with('success', 'Metal price deleted successfully.');
    }
}
