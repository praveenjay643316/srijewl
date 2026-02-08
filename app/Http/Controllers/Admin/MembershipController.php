<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function index()
    {
    $memberships = Membership::latest()->get();
        return view('admin.memberships.index', compact('memberships'));
    }

    public function create()
    {
        return view('admin.memberships.create');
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

        Membership::create($data);

        return redirect()->route('memberships.index')->with('success', 'Live order created successfully');
    }

    public function show($id)
    {
        $order = Membership::findOrFail($id);
        return view('admin.memberships.show', compact('order'));
    }

    public function edit($id)
    {
        $order = Membership::findOrFail($id);
        return view('admin.memberships.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Membership::findOrFail($id);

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

        return redirect()->route('memberships.index')->with('success', 'Live order updated successfully');
    }

    public function destroy($id)
    {
        $order = Membership::findOrFail($id);
        $order->delete();

        return redirect()->route('memberships.index')->with('success', 'Live order deleted successfully');
    }
}
