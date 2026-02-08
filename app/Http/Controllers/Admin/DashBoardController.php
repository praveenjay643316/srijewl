<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Models\Role;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use App\Models\Order;

class DashBoardController extends Controller
{
    public function index()
    {
        // Count the number of users based on their role
        $userCounts = Role::withCount('users')->get(); // each role with user count
    $categoryCount = Category::count();
    $subcategoryCount = SubCategory::count();
    $productCount = Product::count();
    $orderCount = Order::count();

    return view('admin.dashboard.dashboard', compact(
        'userCounts',
        'categoryCount',
        'subcategoryCount',
        'productCount',
        'orderCount'
    ));

}
}

