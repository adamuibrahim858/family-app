<?php

namespace App\Services;

use App\Models\SystemNotification;
use App\Models\User;
use App\Models\Person;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    public function sendToUser(int $userId, string $title, string $body, ?array $data = null): SystemNotification
    {
        return SystemNotification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'status' => 'unread',
            'created_by' => Auth::id(),
        ]);
    }

    public function sendToPerson(int $personId, string $title, string $body, ?array $data = null): ?SystemNotification
    {
        $person = Person::find($personId);
        $user = $person ? User::where('email', $person->email)->first() : null;

        return SystemNotification::create([
            'user_id' => $user?->id,
            'person_id' => $personId,
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'status' => 'unread',
            'created_by' => Auth::id(),
        ]);
    }

    public function broadcastToAll(string $title, string $body, ?array $data = null): int
    {
        $users = User::all();
        $count = 0;
        foreach ($users as $user) {
            SystemNotification::create([
                'user_id' => $user->id,
                'title' => $title,
                'body' => $body,
                'data' => $data,
                'status' => 'unread',
                'created_by' => Auth::id(),
            ]);
            $count++;
        }
        return $count;
    }

    public function markAsRead(int $notificationId, ?int $userId = null): bool
    {
        $query = SystemNotification::where('id', $notificationId);
        if ($userId) {
            $query->where('user_id', $userId);
        }

        $notification = $query->first();
        if (!$notification) {
            return false;
        }

        return $notification->update([
            'status' => 'read',
            'read_at' => now(),
        ]);
    }

    public function markAsUnread(int $notificationId, ?int $userId = null): bool
    {
        $query = SystemNotification::where('id', $notificationId);
        if ($userId) {
            $query->where('user_id', $userId);
        }

        $notification = $query->first();
        if (!$notification) {
            return false;
        }

        return $notification->update([
            'status' => 'unread',
            'read_at' => null,
        ]);
    }

    public function markAllAsRead(?int $userId = null): int
    {
        $query = SystemNotification::where('status', 'unread');
        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->update([
            'status' => 'read',
            'read_at' => now(),
        ]);
    }
}
