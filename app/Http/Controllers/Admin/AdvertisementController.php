<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    public function index()
    {
        return response()->json(Advertisement::all());
    }

    public function create()
    {
        return view('advertisements.create');
    }

    public function store(Request $request)
    {
        $advertisement = Advertisement::create($request->all());
        return response()->json($advertisement, 201);
    }

    public function edit($id)
    {
        $advertisement = Advertisement::findOrFail($id);
        return view('advertisements.edit', compact('advertisement'));
    }

    public function update(Request $request, $id)
    {
        $advertisement = Advertisement::findOrFail($id);
        $advertisement->update($request->all());
        return response()->json($advertisement);
    }

    public function destroy($id)
    {
        Advertisement::destroy($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}

