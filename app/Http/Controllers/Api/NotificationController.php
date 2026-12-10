<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SystemNotificationResource;
use App\Models\SystemNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = auth('sanctum')->user() ?? $request->user();
        $perPage = max(1, min(100, $request->integer('per_page', 15)));

        $query = SystemNotification::query()->orderBy('created_at', 'desc');
        if ($user) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereNull('user_id');
            });
        } else {
            $query->whereNull('user_id');
        }

        return SystemNotificationResource::collection($query->paginate($perPage));
    }

    public function markAsRead(Request $request, $id): JsonResponse
    {
        $user = auth('sanctum')->user() ?? $request->user();
        $notification = SystemNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->orWhereNull('user_id');
        })->findOrFail($id);

        if ($notification->user_id !== null) {
            $notification->update([
                'status' => 'read',
                'read_at' => now(),
            ]);
        }

        return response()->json(['message' => 'Notification marked as read']);
    }
}
