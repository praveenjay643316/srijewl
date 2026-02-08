<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function list()
{
    
    $galleries = Gallery::all()->map(function ($gallery) {
        $gallery->image_path = url($gallery->image_path);
        return $gallery;
    });
    // Return the carousels as a JSON response
    return response()->json([
        'status' => 'success',
        'data' => $galleries,
    ], 200);
}

}
