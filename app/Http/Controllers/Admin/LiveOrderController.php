<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiveOrder;
use Illuminate\Http\Request;

class LiveOrderController extends Controller
{
    public function index()
    {
    $liveorders = LiveOrder::with('product')->latest()->get();
        return view('admin.liveorders.index', compact('liveorders'));
    }

    public function create()
    {
        return view('admin.liveorders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'product_id' => 'required|integer',
            'gram' => 'nullable|string|max:100',
            'gold_or_silver' => 'required|in:gold,silver',
            'other_info' => 'nullable|string',
            'status' => 'nullable|in:pending,processing,completed,cancelled',
        ]);

        $data = $request->all();
        $data['status'] = $request->status ?? 'pending';

        LiveOrder::create($data);

        return redirect()->route('liveorders.index')->with('success', 'Live order created successfully');
    }

    public function show($id)
    {
        $order = LiveOrder::findOrFail($id);
        return view('admin.liveorders.show', compact('order'));
    }

    public function edit($id)
    {
        $order = LiveOrder::findOrFail($id);
        return view('admin.liveorders.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = LiveOrder::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'product_id' => 'required|integer',
            'gram' => 'nullable|string|max:100',
            'gold_or_silver' => 'required|in:gold,silver',
            'other_info' => 'nullable|string',
            'status' => 'nullable|in:pending,processing,completed,cancelled',
        ]);

        $order->update($request->all());

        return redirect()->route('liveorders.index')->with('success', 'Live order updated successfully');
    }

    public function destroy($id)
    {
        $order = LiveOrder::findOrFail($id);
        $order->delete();

        return redirect()->route('liveorders.index')->with('success', 'Live order deleted successfully');
    }

    public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,processing,completed,cancelled',
    ]);

    $order = LiveOrder::findOrFail($id);
    $order->status = $request->status;
    $order->save();

    return response()->json(['success' => true, 'message' => 'Status updated successfully']);
}

}
