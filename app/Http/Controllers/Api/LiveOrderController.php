<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LiveOrder;

class LiveOrderController extends Controller
{
    /**
     * 🟢 List all live orders (with product)
     */
    public function index()
    {
        // $orders = LiveOrder::with('product')->latest()->get();
        
        $user = auth()->user();

        $orders = LiveOrder::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json([
            'code' => 200,
            'message' => 'Live orders fetched successfully',
            'data' => $orders
        ]);
    }
    
//     public function index(Request $request)
// {
//     $orders = LiveOrder::with('product')
//         ->where('user_id', $request->user_id)
//         ->where('product_id', $request->product_id)
//         ->latest()
//         ->get();

//     return response()->json([
//         'code' => 200,
//         'message' => 'Orders fetched successfully',
//         'data' => $orders,
//     ]);
// }


    /**
     * 🟢 Store a new live order
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'product_id' => 'required|integer|exists:products,id',
            'gram' => 'nullable|string|max:100',
            'gold_or_silver' => 'required|in:gold,silver',
            'other_info' => 'nullable|string',
            'status' => 'nullable|in:pending,processing,completed,cancelled',
        ]);
        
       $user = auth()->user();
       
        $order = LiveOrder::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'product_id' => $request->product_id,
            'gram' => $request->gram,
            'gold_or_silver' => $request->gold_or_silver,
            'other_info' => $request->other_info,
            'status' => $request->status ?? 'pending',
            'user_id' => $user->id
        ]);

        // Include product relationship after creation
        $order->load('product');

        return response()->json([
            'code' => 201,
            'message' => 'Live order created successfully',
            'data' => $order
        ]);
    }

    /**
     * 🟢 Show a single live order by ID (with product)
     */
    // public function show($id)
    // {
        
    //     $order = LiveOrder::with('product','user')->find($id);

    //     if (!$order) {
    //         return response()->json([
    //             'code' => 404,
    //             'message' => 'Live order not found',
    //         ]);
    //     }

    //     return response()->json([
    //         'code' => 200,
    //         'message' => 'Live order fetched successfully',
    //         'data' => $order
    //     ]);
    // }
    
    
    public function show($id)
{
    $order = LiveOrder::find($id);

    if (!$order) {
        return response()->json([
            'code' => 404,
            'message' => 'Live order not found',
        ]);
    }

    return response()->json([
        'code' => 200,
        'message' => 'Live order fetched successfully',
        'data' => [
            'user_id' => $order->user_id,
            'product_id' => $order->product_id,
        ]
    ]);
}

    
}
