<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scheme;
use Illuminate\Http\Request;

class SchemeController extends Controller
{
    /**
     * Display all schemes
     */
    public function index()
    {
        $schemes = Scheme::orderBy('id', 'DESC')->paginate(10);
        return view('admin.schemes.index', compact('schemes'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.schemes.create');
    }

    /**
     * Store scheme
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'           => 'required|string|max:255',
            'scheme_type'     => 'required',
            'min_amount'      => 'nullable|numeric',
            'max_amount'      => 'nullable|numeric',
            'duration_months' => 'nullable|integer',
            'bonus_percentage'=> 'nullable|numeric',
            'gold_rate_freeze'=> 'nullable|numeric',
            'min_weight'      => 'nullable|numeric',
            'max_weight'      => 'nullable|numeric',
        ]);

        Scheme::create($request->all());

        return redirect()->route('schemes.index')
            ->with('success', 'Scheme created successfully');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $scheme = Scheme::findOrFail($id);
        return view('admin.schemes.edit', compact('scheme'));
    }

    /**
     * Update scheme
     */
    public function update(Request $request, $id)
    {
        $scheme = Scheme::findOrFail($id);

        $request->validate([
            'title'           => 'required|string|max:255',
            'scheme_type'     => 'required',
            'min_amount'      => 'nullable|numeric',
            'max_amount'      => 'nullable|numeric',
            'duration_months' => 'nullable|integer',
            'bonus_percentage'=> 'nullable|numeric',
            'gold_rate_freeze'=> 'nullable|numeric',
            'min_weight'      => 'nullable|numeric',
            'max_weight'      => 'nullable|numeric',
        ]);

        $scheme->update($request->all());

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
}
