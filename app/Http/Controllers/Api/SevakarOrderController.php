<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SevakarOrder;
use Illuminate\Support\Facades\Validator;

class SevakarOrderController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category' => 'required|string|max:50',
            'shop_name' => 'nullable|string|max:255',
            'item_details' => 'required|string',
            'special_request' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '_' . $file->getClientOriginalName();

            // Store file in public/sevakar_photos
            $file->move(public_path('sevakar_photos'), $fileName);

            // Save relative path for DB
            $photoPath = 'sevakar_photos/' . $fileName;
        }

        $order = SevakarOrder::create([
            'category' => $request->category,
            'shop_name' => $request->shop_name,
            'item_details' => $request->item_details,
            'special_request' => $request->special_request,
            'photo' => $photoPath,
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $order
        ], 201);
    }
}
