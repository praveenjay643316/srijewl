<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // GET /api/notifications
    public function index()
    {
        // Fetch all notifications, latest first
        $notifications = Notification::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $notifications
        ]);
    }
}
