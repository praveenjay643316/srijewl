<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
   public function index()
    {
        $ads = Advertisement::latest()->get();

        return response()->json([
            'message' => 'Advertisements fetched successfully',
            'data' => $ads
        ], 200);
    }

    // ✅ Store a new advertisement
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $ad = Advertisement::create([
            'name' => $validated['name']
        ]);

        return response()->json([
            'message' => 'Advertisement created successfully',
            'data' => $ad
        ], 201);
    }
}

