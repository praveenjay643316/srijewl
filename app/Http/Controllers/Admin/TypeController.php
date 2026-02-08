<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function index()
    {
        $types = Type::all();
        return view('admin.types.index', compact('types'));
    }

    public function create()
    {
        return view('admin.types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:types,name',
            'description' => 'nullable|string',
        ]);

        Type::create($request->all());

        return redirect()->route('types.index')->with('success', 'Type created successfully.');
    }

    public function edit(Type $type)
    {
        return view('admin.types.create', compact('type'));
    }

    public function update(Request $request, Type $type)
    {
        $request->validate([
            'name' => 'required|string|unique:types,name,' . $type->id,
            'description' => 'nullable|string',
        ]);

        $type->update($request->all());

        return redirect()->route('types.index')->with('success', 'Type updated successfully.');
    }

    public function destroy(Type $type)
    {
        $type->delete();
        return redirect()->route('types.index')->with('success', 'Type deleted successfully.');
    }
}
