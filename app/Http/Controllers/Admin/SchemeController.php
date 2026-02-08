<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scheme;
use App\Models\SchemeType;
use App\Models\MetalPrice;
use Illuminate\Http\Request;

class SchemeController extends Controller
{
    /**
     * Display all schemes
     */
    public function index()
    {
        $schemes = Scheme::with(['schemeType', 'metal'])
            ->orderBy('id', 'DESC')
            ->paginate(10);
        
        return view('admin.schemes.index', compact('schemes'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $metals = MetalPrice::all();
        $schemeTypes = SchemeType::active()->get();
        
        return view('admin.schemes.create', compact('metals', 'schemeTypes'));
    }

    /**
     * Store scheme
     * NOTE: We DO NOT store gold_rate_freeze anymore
     * Metal price is dynamic and locked only at payment time
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'scheme_type_id'    => 'required|exists:scheme_types,id',
            'metal_id'          => 'required|exists:metal_prices,id',
            'min_amount'        => 'required|numeric|min:0',
            'max_amount'        => 'required|numeric|min:0|gte:min_amount',
            'duration_months'   => 'required|integer|min:1',
            'bonus_percentage'  => 'nullable|numeric|min:0|max:100',
            'description'       => 'nullable|string',
        ]);

        // Create scheme WITHOUT gold_rate_freeze
        Scheme::create([
            'title' => $request->title,
            'description' => $request->description,
            'scheme_type_id' => $request->scheme_type_id,
            'metal_id' => $request->metal_id,
            'min_amount' => $request->min_amount,
            'max_amount' => $request->max_amount,
            'duration_months' => $request->duration_months,
            'bonus_percentage' => $request->bonus_percentage,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('schemes.index')
            ->with('success', 'Scheme created successfully');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $scheme = Scheme::with(['schemeType', 'metal'])->findOrFail($id);
        $metals = MetalPrice::all();
        $schemeTypes = SchemeType::active()->get();
        
        return view('admin.schemes.edit', compact('scheme', 'metals', 'schemeTypes'));
    }

    /**
     * Update scheme
     */
    public function update(Request $request, $id)
    {
        $scheme = Scheme::findOrFail($id);

        $request->validate([
            'title'             => 'required|string|max:255',
            'scheme_type_id'    => 'required|exists:scheme_types,id',
            'metal_id'          => 'required|exists:metal_prices,id',
            'min_amount'        => 'required|numeric|min:0',
            'max_amount'        => 'required|numeric|min:0|gte:min_amount',
            'duration_months'   => 'required|integer|min:1',
            'bonus_percentage'  => 'nullable|numeric|min:0|max:100',
            'description'       => 'nullable|string',
        ]);

        // Update WITHOUT gold_rate_freeze
        $scheme->update([
            'title' => $request->title,
            'description' => $request->description,
            'scheme_type_id' => $request->scheme_type_id,
            'metal_id' => $request->metal_id,
            'min_amount' => $request->min_amount,
            'max_amount' => $request->max_amount,
            'duration_months' => $request->duration_months,
            'bonus_percentage' => $request->bonus_percentage,
            'is_active' => $request->is_active ?? $scheme->is_active,
        ]);

        return redirect()->route('schemes.index')
            ->with('success', 'Scheme updated successfully');
    }

    /**
     * Soft delete
     */
    public function destroy($id)
    {
        $scheme = Scheme::findOrFail($id);
        $scheme->delete();

        return redirect()->route('schemes.index')
            ->with('success', 'Scheme deleted successfully');
    }

    /**
     * Get current metal price for display (AJAX)
     */
    public function getMetalPrice(Request $request)
    {
        $metal = MetalPrice::find($request->metal_id);
        
        return response()->json([
            'success' => true,
            'price' => $metal ? $metal->price_per_gram : 0,
            'unit' => $metal ? $metal->unit : '',
            'metal_name' => $metal ? $metal->metal_name : '',
            'note' => 'This is current price. Price will be locked at payment time.'
        ]);
    }
}