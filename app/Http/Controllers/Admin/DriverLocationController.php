<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DriverLocation;
use App\Models\User;

class DriverLocationController extends Controller
{
    // public function showMap($driverId)
    // {
    //     // Fetch the driver by driver_id and ensure the role_id is 1 (driver)
    //     $driver = User::where('id', $driverId)
    //         ->where('role_id', 1)
    //         ->first();

    //     // If driver is not found or has invalid role
    //     if (!$driver) {
    //         return redirect()->route('dashboard')->with('error', 'Driver not found or invalid role');
    //     }

    //     // Fetch the latest location of the driver
    //     $driverLocation = DriverLocation::where('driver_id', $driverId)
    //         ->latest()
    //         ->first();

    //     return view('driver-map', [
    //         'driverLocation' => $driverLocation
    //     ]);
    // }
   public function showMap()
    {
        // Fetch all drivers (role_id = 1) with their latest location
        $driverLocations = DriverLocation::whereHas('driver', function ($query) {
            $query->where('role_id', 1);
        })
        ->with('driver')
        ->latest()
        ->get()
        ->map(function ($loc) {
            return [
                'id' => $loc->driver->id ?? null,
                'name' => $loc->driver->name ?? 'Unknown',
                'latitude' => $loc->latitude,
                'longitude' => $loc->longitude
            ];
        })
        ->filter(function ($loc) {
            return $loc['latitude'] && $loc['longitude'];
        })
        ->values();

        return view('admin.location.index', [
            'driverLocations' => $driverLocations
        ]);
    }


public function getLocations()
{
    $driverLocations = DriverLocation::whereHas('driver', function ($query) {
        $query->where('role_id', 1);
    })
    ->with('driver')
    ->latest()
    ->get()
    ->map(function ($loc) {
        return [
            'id' => $loc->driver->id ?? null,
            'name' => $loc->driver->name ?? 'Unknown',
            'latitude' => $loc->latitude,
            'longitude' => $loc->longitude
        ];
    })
    ->filter(function ($loc) {
        return $loc['latitude'] && $loc['longitude'];
    })
    ->values();

    return response()->json($driverLocations);
}

    
}
