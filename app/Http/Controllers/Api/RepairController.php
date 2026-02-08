<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Repair;

class RepairController extends Controller
{
    // 🟢 Get all repairs
    public function index()
    {
        $user = auth()->user();
        $repairs = Repair::orderBy('id', 'desc')->where('user_id', $user->id)->get();

        return response()->json([
            'code' => 200,
            'message' => 'Repairs fetched successfully',
            'data' => $repairs
        ]);
    }

    // 🟢 Store new repair
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:100',
    //         'phone' => 'required|string|max:20',
    //         'gram' => 'nullable|string|max:100',
    //         'other_info' => 'nullable|string',
    //         'status' => 'nullable|in:pending,in_progress,completed,cancelled',
    //     ]);
        
    //     $user = auth()->user();

    //     $repair = Repair::create($validated);

    //     return response()->json([
    //         'code' => 201,
    //         'message' => 'Repair created successfully',
    //         'data' => $repair
    //     ]);
    // }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'gram' => 'nullable|string|max:100',
            'other_info' => 'nullable|string',
            'status' => 'nullable|in:pending,in_progress,completed,cancelled',
        ]);
    
        $repair = Repair::create(array_merge($validated, [
            'user_id' => auth()->id(),
        ]));
    
        return response()->json([
            'code' => 201,
            'message' => 'Repair created successfully',
            'data' => $repair,
        ]);
    }
    
    public function show($id)
    {
        $repair = Repair::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
    
        if (!$repair) {
            return response()->json([
                'code' => 404,
                'message' => 'Repair not found',
            ]);
        }
    
        return response()->json([
            'code' => 200,
            'message' => 'Repair fetched successfully',
            'data' => $repair,
        ]);
    }



    // 🟢 Show single repair by ID
    // public function show($id)
    // {
    //     $repair = Repair::find($id);

    //     if (!$repair) {
    //         return response()->json([
    //             'code' => 404,
    //             'message' => 'Repair not found'
    //         ]);
    //     }

    //     return response()->json([
    //         'code' => 200,
    //         'message' => 'Repair fetched successfully',
    //         'data' => $repair
    //     ]);
    // }
}
