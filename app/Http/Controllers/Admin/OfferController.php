<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::latest()->get();
        return view('admin.offers.index', compact('offers'));
    }

    public function create()
    {
        return view('admin.offers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price_limit' => 'nullable|numeric',
            'discount_percent' => 'nullable|integer',
        ]);

        Offer::create($request->all());

        return redirect()->route('offers.index')->with('success', 'Offer created successfully');
    }

    public function edit(Offer $offer)
    {
        return view('admin.offers.edit', compact('offer'));
    }

     public function show(Offer $offer)
    {
        return view('offers.edit', compact('offer'));
    }

    public function update(Request $request, Offer $offer)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price_limit' => 'nullable|numeric',
            'discount_percent' => 'nullable|integer',
        ]);

        $offer->update($request->all());

        return redirect()->route('offers.index')->with('success', 'Offer updated successfully');
    }

    public function destroy(Offer $offer)
    {
        $offer->delete();
        return redirect()->route('offers.index')->with('success', 'Offer deleted');
    }

    public function data()
{
    $offers = Offer::orderBy('created_at', 'desc')->get();
    return response()->json([
        'data' => $offers
    ]);
}

}
