<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SystemNotificationResource;
use App\Models\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = SystemNotification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return SystemNotificationResource::collection($notifications);
    }

    public function markAsRead($id): JsonResponse
    {
        $notification = SystemNotification::where('user_id', auth()->id())->findOrFail($id);
        $notification->update([
            'status' => 'read',
            'read_at' => now(),
        ]);
        return response()->json(['message' => 'Notification marked as read']);
    }
}
