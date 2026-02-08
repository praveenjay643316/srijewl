<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index()
    {
        return response()->json(Medicine::all());
    }

    public function create()
    {
        return view('medicines.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('uploads/medicines', 'public');
            $data['photo'] = $path;
        }

        $medicine = Medicine::create($data);
        return response()->json($medicine, 201);
    }

    public function edit($id)
    {
        $medicine = Medicine::findOrFail($id);
        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('uploads/medicines', 'public');
            $data['photo'] = $path;
        }

        $medicine->update($data);
        return response()->json($medicine);
    }

    public function destroy($id)
    {
        Medicine::destroy($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}

