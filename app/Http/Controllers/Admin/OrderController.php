<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        return view('admin.orders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gram' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'other_info' => 'nullable|string',
            'status' => 'nullable|in:pending,in_progress,completed,cancelled',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('orders', 'public');
        }

        $data['status'] = $request->status ?? 'pending';

        Order::create($data);

        return redirect()->route('orders.index')->with('success', 'Order created successfully');
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gram' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'other_info' => 'nullable|string',
            'status' => 'nullable|in:pending,in_progress,completed,cancelled',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            if ($order->photo && Storage::exists('public/' . $order->photo)) {
                Storage::delete('public/' . $order->photo);
            }
            $data['photo'] = $request->file('photo')->store('orders', 'public');
        }

        $order->update($data);

        return redirect()->route('orders.index')->with('success', 'Order updated successfully');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        if ($order->photo && Storage::exists('public/' . $order->photo)) {
            Storage::delete('public/' . $order->photo);
        }
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully');
    }
    public function updateStatus(Request $request, $id)
{
    $order = Order::find($id);
    if (!$order) {
        return response()->json(['success' => false, 'message' => 'Order not found']);
    }

    $order->status = $request->status;
    $order->save();

    return response()->json(['success' => true]);
}

}
