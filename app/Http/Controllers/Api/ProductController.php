<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
    public function list()
    {
        $products = Product::all()->map(function ($product) {
            // Adding the full URL for the product image
            $product->image = url($product->image);

            // Assuming there is a 'subcategory' relationship defined in the Product model
            $product->subcategory_name = $product->subcategory ? $product->subcategory->name : null;

            return $product;
        });

        return response()->json([
            'message' => 'Product list fetched successfully',
            'data' => $products,
        ], 200);
    }

}
