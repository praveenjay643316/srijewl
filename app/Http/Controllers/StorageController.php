<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;

class StorageController extends Controller
{
    public function createStorageLink()
{
    try {
        if (!function_exists('symlink')) {
            return response()->json([
                'error' => 'symlink() function is disabled on this server.'
            ], 500);
        }

        Artisan::call('storage:link');
        return response()->json(['message' => 'Storage link created successfully.']);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to create storage link.',
            'details' => $e->getMessage()
        ], 500);
    }
}

}
