<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    // GET /api/offers
    public function index()
    {
        // Fetch all active offers, latest first
        $offers = Offer::where('active_status', 1)
                        ->orderBy('created_at', 'desc')
                        ->get();

        return response()->json([
            'status' => true,
            'data' => $offers
        ]);
    }
}
