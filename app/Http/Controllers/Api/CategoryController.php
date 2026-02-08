<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Collection;

class CategoryController extends Controller
{
   public function list()
{
    $categories = Category::all()->map(function ($category) {
        // Ensure image has full URL
        $category->image = $category->image ? url($category->image) : null;
        return $category;
    });

    return response()->json([
        'message' => 'Categories fetched successfully',
        'data' => $categories,
    ], 200);
}

 public function collections()
{
    $categories = Collection::all()->map(function ($category) {
        // Ensure image has full URL
        $category->image = $category->image ? url($category->image) : null;
        return $category;
    });

    return response()->json([
        'message' => 'Collections fetched successfully',
        'data' => $categories,
    ], 200);
}

}
