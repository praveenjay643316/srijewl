<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // 🟢 List all orders
    public function index()
    {
        $user = auth()->user();
        $orders = Order::orderBy('id', 'desc')->where('user_id', $user->id)->get();

        // ✅ Convert image paths to full URLs
        $orders->transform(function ($order) {
            $order->photo = $order->photo ? url($order->photo) : null;
            return $order;
        });

        return response()->json([
            'code' => 200,
            'message' => 'Orders fetched successfully',
            'data' => $orders
        ]);
    }

    // 🟢 Create a new order
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:100',
    //         'phone' => 'required|string|max:20',
    //         'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    //         'gram' => 'nullable|string|max:100',
    //         'size' => 'nullable|string|max:50',
    //         'other_info' => 'nullable|string',
    //         'status' => 'nullable|in:pending,processing,completed,cancelled',
    //     ]);

    //     // ✅ Store file in public/uploads/orders
    //     if ($request->hasFile('photo')) {
    //         $image = $request->file('photo');
    //         $imageName = time() . '_' . Str::random(6) . '.' . $image->getClientOriginalExtension();
    //         $destinationPath = public_path('uploads/orders');
    //         $image->move($destinationPath, $imageName);
    //         $validated['photo'] = 'uploads/orders/' . $imageName; // ✅ relative public path
    //     }

    //     $order = Order::create($validated);
    //     $order->photo = $order->photo ? url($order->photo) : null;

    //     return response()->json([
    //         'code' => 201,
    //         'message' => 'Order created successfully',
    //         'data' => $order
    //     ]);
    // }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gram' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:50',
            'other_info' => 'nullable|string',
            'status' => 'nullable|in:pending,processing,completed,cancelled',
        ]);
    
        // ✅ Store image
        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $imageName = time() . '_' . Str::random(6) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/orders'), $imageName);
            $validated['photo'] = 'uploads/orders/' . $imageName;
        }
    
        // ✅ Attach logged-in user_id
        $validated['user_id'] = auth()->id();
    
        $order = Order::create($validated);
    
        // Optional: full photo URL
        $order->photo = $order->photo ? url($order->photo) : null;
    
        return response()->json([
            'code' => 201,
            'message' => 'Order created successfully',
            'data' => $order,
        ]);
    }


    // 🟢 Show a single order
    public function show($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'code' => 404,
                'message' => 'Order not found'
            ]);
        }

        // ✅ Convert to full URL
        $order->photo = $order->photo ? url($order->photo) : null;

        return response()->json([
            'code' => 200,
            'message' => 'Order fetched successfully',
            'data' => $order
        ]);
    }

    // 🟢 Update an order
    public function update(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['code' => 404, 'message' => 'Order not found']);
        }

        $validated = $request->validate([
            'name' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gram' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:50',
            'other_info' => 'nullable|string',
            'status' => 'nullable|in:pending,processing,completed,cancelled',
        ]);

        // ✅ Replace photo if new one uploaded
        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $imageName = time() . '_' . Str::random(6) . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/orders');
            $image->move($destinationPath, $imageName);
            $validated['photo'] = 'uploads/orders/' . $imageName;
        }

        $order->update($validated);
        $order->photo = $order->photo ? url($order->photo) : null;

        return response()->json([
            'code' => 200,
            'message' => 'Order updated successfully',
            'data' => $order
        ]);
    }

    // 🟢 Delete an order
    public function destroy($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['code' => 404, 'message' => 'Order not found']);
        }

        // ✅ Delete the image from public folder if exists
        if ($order->photo && file_exists(public_path(str_replace(url('/'), '', $order->photo)))) {
            @unlink(public_path(str_replace(url('/'), '', $order->photo)));
        }

        $order->delete();

        return response()->json([
            'code' => 200,
            'message' => 'Order deleted successfully'
        ]);
    }
}
