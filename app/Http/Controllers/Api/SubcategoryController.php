<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subcategory;
use App\Models\SubMenu;

class SubcategoryController extends Controller
{
public function list(Request $request)
{
    $categoryId = $request->query('category_id');

    // ✅ Base query with product + type relation
    $query = Subcategory::with(['products.type', 'category']);

    // ✅ If category_id is given → filter
    if ($categoryId) {
        $query->where('category_id', $categoryId);
    }

    $subCategories = $query->get();

    // ✅ If nothing found
    if ($subCategories->isEmpty()) {
        return response()->json([
            'code' => 404,
            'message' => $categoryId
                ? 'No subcategories or products found for this category'
                : 'No subcategories or products available',
        ]);
    }

    // ✅ Active subcategory = first one
    $activeSubCategory = $subCategories->first();
    $activeSubCategoryId = $activeSubCategory ? $activeSubCategory->id : 0;

    // ✅ Flatten all products across all subcategories
    $products = $subCategories->flatMap(function ($subcategory) {
        return $subcategory->products->map(function ($product) use ($subcategory) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'weight' => $product->weight,
                'type' => $product->type ? [
                    'id' => $product->type->id,
                    'name' => $product->type->name,
                ] : null,
                'image' => $product->image ? url($product->image) : null,
                'subcategory_id' => $subcategory->id,
                'subcategory_name' => $subcategory->name,
                'category_id' => $subcategory->category_id,
                'created_at' => $product->created_at,
                'updated_at' => $product->updated_at,
            ];
        });
    });

    // ✅ Final data structure
    $data = [
        'active_subcategory' => $activeSubCategoryId,
        'subcategories' => $subCategories->map(function ($subcategory) {
            return [
                'id' => $subcategory->id,
                'name' => $subcategory->name,
                'image' => $subcategory->image ? url($subcategory->image) : null,
                'category_id' => $subcategory->category_id,
            ];
        }),
        'products' => $products,
    ];

    return response()->json([
        'code' => 200,
        'message' => $categoryId
            ? 'Subcategories and products fetched successfully for this category'
            : 'All subcategories and products fetched successfully',
        'data' => $data,
    ]);
}

}
