<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CleaningService;

class CleaningServiceController extends Controller
{
    // Get all cleaning service requests
    public function index()
    {
        return response()->json(CleaningService::all(), 200);
    }

    // Store a new cleaning service request
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
        ]);

        $service = CleaningService::create($validated);

        return response()->json([
            'message' => 'Cleaning service request created successfully',
            'data' => $service
        ], 201);
    }

    // View single request
    public function show($id)
    {
        $service = CleaningService::find($id);

        if (!$service) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        return response()->json($service, 200);
    }

    // Update request
    public function update(Request $request, $id)
    {
        $service = CleaningService::find($id);

        if (!$service) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'address' => 'sometimes|string',
            'phone' => 'sometimes|string|max:20',
        ]);

        $service->update($validated);

        return response()->json([
            'message' => 'Cleaning service request updated successfully',
            'data' => $service
        ]);
    }

    // Delete request
    public function destroy($id)
    {
        $service = CleaningService::find($id);

        if (!$service) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $service->delete();

        return response()->json(['message' => 'Deleted successfully'], 200);
    }
}
