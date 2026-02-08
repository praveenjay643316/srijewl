<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    // List all medicines
    public function index()
    {
        $medicines = Medicine::latest()->get();

        return response()->json([
            'message' => 'Medicines fetched successfully',
            'data' => $medicines
        ], 200);
    }

    // Store new medicine
    public function store(Request $request)
    {
        $validated = $request->validate([
            'medical_name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png',
            'special_preference' => 'nullable|string',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('medicines'), $fileName);
            $photoPath = 'medicines/' . $fileName;
        }

        $medicine = Medicine::create([
            'medical_name' => $validated['medical_name'],
            'photo' => $photoPath,
            'special_preference' => $validated['special_preference'] ?? null,
        ]);

        return response()->json([
            'message' => 'Medicine created successfully',
            'data' => $medicine
        ], 201);
    }

    // Show single medicine
    public function show($id)
    {
        $medicine = Medicine::find($id);

        if (!$medicine) {
            return response()->json(['message' => 'Medicine not found'], 404);
        }

        return response()->json([
            'message' => 'Medicine fetched successfully',
            'data' => $medicine
        ], 200);
    }

    // Update medicine
    public function update(Request $request, $id)
    {
        $medicine = Medicine::find($id);

        if (!$medicine) {
            return response()->json(['message' => 'Medicine not found'], 404);
        }

        $validated = $request->validate([
            'medical_name' => 'sometimes|required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png',
            'special_preference' => 'nullable|string',
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('medicines'), $fileName);
            $medicine->photo = 'medicines/' . $fileName;
        }

        if (isset($validated['medical_name'])) {
            $medicine->medical_name = $validated['medical_name'];
        }

        if (isset($validated['special_preference'])) {
            $medicine->special_preference = $validated['special_preference'];
        }

        $medicine->save();

        return response()->json([
            'message' => 'Medicine updated successfully',
            'data' => $medicine
        ], 200);
    }

    // Delete medicine
    public function destroy($id)
    {
        $medicine = Medicine::find($id);

        if (!$medicine) {
            return response()->json(['message' => 'Medicine not found'], 404);
        }

        $medicine->delete();

        return response()->json(['message' => 'Medicine deleted successfully'], 200);
    }
}
