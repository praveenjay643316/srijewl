<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Repair;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    public function index()
    {
        $repairs = Repair::latest()->get();
        return view('admin.repairs.index', compact('repairs'));
    }

    public function create()
    {
        return view('admin.repairs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'gram' => 'nullable|string|max:100',
            'other_info' => 'nullable|string',
            'status' => 'nullable|in:pending,in_progress,completed,cancelled',
        ]);

        $data = $request->all();
        $data['status'] = $request->status ?? 'pending';

        Repair::create($data);

        return redirect()->route('repairs.index')->with('success', 'Repair created successfully');
    }

    public function show($id)
    {
        $repair = Repair::findOrFail($id);
        return view('admin.repairs.show', compact('repair'));
    }

    public function edit($id)
    {
        $repair = Repair::findOrFail($id);
        return view('admin.repairs.edit', compact('repair'));
    }

    public function update(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'gram' => 'nullable|string|max:100',
            'other_info' => 'nullable|string',
            'status' => 'nullable|in:pending,in_progress,completed,cancelled',
        ]);

        $repair->update($request->all());

        return redirect()->route('repairs.index')->with('success', 'Repair updated successfully');
    }

    public function destroy($id)
    {
        $repair = Repair::findOrFail($id);
        $repair->delete();

        return redirect()->route('repairs.index')->with('success', 'Repair deleted successfully');
    }
}
