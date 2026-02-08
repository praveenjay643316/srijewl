<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use App\Models\Gallery;
use App\Models\Trending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function list()
{
    
    $carousels = Carousel::all()->map(function ($carousel) {
        $carousel->image_path = url($carousel->image_path);
        return $carousel;
    });
    // Return the carousels as a JSON response
    return response()->json([
        'status' => 'success',
        'data' => $carousels,
    ], 200);
}
 public function trendings()
{
    
    $trendings = Trending::all()->map(function ($trending) {
        $trending->image_path = url($trending->image_path);
        return $trending;
    });
    // Return the carousels as a JSON response
    return response()->json([
        'status' => 'success',
        'data' => $trendings,
    ], 200);
}

public function galleries()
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
