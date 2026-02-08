<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchemeImage;
use Illuminate\Support\Facades\File;

class SchemeImageController extends Controller
{
    public function getUserSchemeImages($user_id)
    {
        try {
            // Fetch scheme images with user phone
            $schemeImages = SchemeImage::with('user:id,phone')
                ->where('user_id', $user_id)
                ->orderBy('created_at', 'desc')
                ->get();

            if ($schemeImages->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No scheme images found for this user',
                    'image_data' => []
                ], 404);
            }

            // Transform response
            $data = $schemeImages->map(function ($schemeImage) {

                $imagePath = public_path($schemeImage->scheme_image_path);
                $imageBase64 = null;

                if (File::exists($imagePath)) {
                    $imageBase64 = base64_encode(File::get($imagePath));
                }

                return [
                    'scheme_id' => $schemeImage->scheme_id,
                    'user_id' => $schemeImage->user_id,
                    'phone' => optional($schemeImage->user)->phone, // ✅ FROM USERS TABLE
                    'scheme_title' => $schemeImage->scheme_title ?? 'Untitled',
                    'scheme_image_base64' => $imageBase64,
                    'scheme_image_url' => asset($schemeImage->scheme_image_path),
                ];
            });

            return response()->json([
                'success' => true,
                'total' => $data->count(),
                'image_data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving scheme images',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
