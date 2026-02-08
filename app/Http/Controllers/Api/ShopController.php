<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $shops = Shop::orderBy('id', 'asc')->get();

        return response()->json([
            'success' => true,
            'total' => $shops->count(),
            'data' => $shops->map(function ($shop) {
                return [
                    'shop_id' => $shop->id,
                    'shop_name' => $shop->shop_name,
                    'shop_contact_number' => $shop->shop_contact_number,
                    'shop_personal_number' => $shop->shop_personal_number,
                    'shop_email' => $shop->shop_email,
                    'shop_image_url' => $shop->shop_image
                        ? asset($shop->shop_image)
                        : null,
                    'shop_address' => $shop->shop_address,
                    'shop_timing' => $shop->shop_timing,
                    'location_url' => $shop->location_url,
                ];
            })
        ]);
    }
}
