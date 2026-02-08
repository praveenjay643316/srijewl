<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tuition;
use Illuminate\Http\Request;

class TuitionController extends Controller
{
    public function index()
    {
        $tuitions = Tuition::latest()->get();

        return response()->json([
            'message' => 'Tuitions fetched successfully',
            'data' => $tuitions
        ], 200);
    }

    // ✅ Store a new tuition
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:100',
            'subject' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $tuition = Tuition::create($validated);

        return response()->json([
            'message' => 'Tuition created successfully',
            'data' => $tuition
        ], 201);
    }
}

