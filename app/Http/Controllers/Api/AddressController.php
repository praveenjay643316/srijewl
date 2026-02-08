<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;

class AddressController extends Controller
{
    public function list()
{
    // Fetch all addresses for the authenticated user
    $addresses = Address::where('user_id', auth()->user()->id)->get();

    return response()->json(['addresses' => $addresses], 200);
}
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:12',
        'address_line_1' => 'required|string|max:255',
        'address_line_2' => 'nullable|string|max:255',
        'city' => 'nullable|string|max:255',
                'state' => 'nullable|string|max:255',

        'active_status' => 'required|boolean',
        'latitude' => 'required|string|max:255',
        'longitude' => 'required|string|max:255',
        'pincode' => 'nullable|string|max:255',
    ]);

    $user = auth()->user();

    // If the new address is active, set all existing addresses to inactive
    if ($validated['active_status'] == true) {
        Address::where('user_id', $user->id)->update(['active_status' => false]);
    }

    // Create the new address
    $address = Address::create([
        'user_id' => $user->id,
        'name' => $validated['name'],
        'house_or_building_no' => $validated['house_or_building_no'],
        'address_line_1' => $validated['address_line_1'],
        'address_line_2' => $validated['address_line_2'],
        'landmark' => $validated['landmark'],
        'active_status' => $validated['active_status'],
        'latitude' => $validated['latitude'],
        'longitude' => $validated['longitude'],
        'pincode' => $validated['pincode'],
    ]);

    return response()->json(['message' => 'Address added successfully', 'address' => $address], 201);
}

    // Add this method in your AddresasController
public function update(Request $request, $id)
{
    // Validate the incoming request
    $validated = $request->validate([
      'name' => 'required|string|max:255',
        'phone' => 'required|string|max:12',
        'address_line_1' => 'required|string|max:255',
        'address_line_2' => 'nullable|string|max:255',
        'city' => 'nullable|string|max:255',
                'state' => 'nullable|string|max:255',

        'active_status' => 'required|boolean',
        'latitude' => 'required|string|max:255',
        'longitude' => 'required|string|max:255',
        'pincode' => 'nullable|string|max:255',

    ]);

    // Find the address by ID and ensure it belongs to the authenticated user
    $address = Address::where('user_id', auth()->user()->id)->find($id);

    if (!$address) {
        return response()->json(['message' => 'Address not found or does not belong to the user'], 404);
    }

    // Update the address fields
    $address->update([
        'name' => $validated['name'],
        'house_or_building_no' => $validated['house_or_building_no'],
        'address_line_1' => $validated['address_line_1'],
        'address_line_2' => $validated['address_line_2'],
        'landmark' => $validated['landmark'],
        'active_status' => $validated['active_status'],
        'latitude' => $validated['latitude'],
        'longitude' => $validated['longitude'],
        'pincode' => $validated['pincode'],

    ]);

    return response()->json(['message' => 'Address updated successfully', 'address' => $address], 200);
}
// Add this method in your AddressController
public function destroy($id)
{
    // Find the address by ID and ensure it belongs to the authenticated user
    $address = Address::where('user_id', auth()->user()->id)->find($id);

    if (!$address) {
        return response()->json(['message' => 'Address not found or does not belong to the user'], 404);
    }

    // Delete the address
    $address->delete();

    return response()->json(['message' => 'Address deleted successfully'], 200);
}
public function updateActiveStatus(Request $request, $addressId)
{
    $user = auth()->user();

    // Find the selected address
    $selectedAddress = Address::where('id', $addressId)
        ->where('user_id', $user->id)
        ->first();

    if (!$selectedAddress) {
        return response()->json(['message' => 'Address not found'], 404);
    }

    // Set all other addresses to inactive
    Address::where('user_id', $user->id)->update(['active_status' => false]);

    // Set selected address to active
    $selectedAddress->update(['active_status' => true]);

    return response()->json(['message' => 'Active address updated', 'address' => $selectedAddress], 200);
}

}
