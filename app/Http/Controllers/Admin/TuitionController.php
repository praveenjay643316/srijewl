<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tuition;
use Illuminate\Http\Request;

class TuitionController extends Controller
{
    public function index()
    {
        return response()->json(Tuition::all());
    }

    public function create()
    {
        return view('tuitions.create');
    }

    public function store(Request $request)
    {
        $tuition = Tuition::create($request->all());
        return response()->json($tuition, 201);
    }

    public function edit($id)
    {
        $tuition = Tuition::findOrFail($id);
        return view('tuitions.edit', compact('tuition'));
    }

    public function update(Request $request, $id)
    {
        $tuition = Tuition::findOrFail($id);
        $tuition->update($request->all());
        return response()->json($tuition);
    }

    public function destroy($id)
    {
        Tuition::destroy($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}

