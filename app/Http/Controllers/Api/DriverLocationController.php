<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use App\Models\DriverLocation;

class DriverLocationController extends Controller
{
    public function updateLocation(Request $request)
{
    $request->validate([
        'driver_id' => 'required|exists:users,id',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    DriverLocation::updateOrCreate(
        ['driver_id' => $request->driver_id],
        ['latitude' => $request->latitude, 'longitude' => $request->longitude]
    );

    return response()->json(['message' => 'Location updated successfully']);
}
public function getLocation($driver_id)
{
    // Fetch the driver's location from the database
    $driverLocation = DriverLocation::where('driver_id', $driver_id)->latest()->first();

    if (!$driverLocation) {
        return response()->json(['message' => 'Driver location not found'], 404);
    }

    // Return the driver's location data
    return response()->json([
        'driver_id' => $driverLocation->driver_id,
        'latitude' => $driverLocation->latitude,
        'longitude' => $driverLocation->longitude,
    ]);
}
}
