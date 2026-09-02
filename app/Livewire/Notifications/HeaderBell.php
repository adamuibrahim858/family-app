<?php

namespace App\Livewire\Notifications;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\SystemNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class HeaderBell extends Component
{
    #[On('notification-updated')]
    public function refreshNotifications(): void
    {
        // Triggers re-render
    }

    public function markRead(int $id, NotificationService $service): void
    {
        $user = Auth::user();
        $userId = $user && $user->role !== 'super_admin' ? $user->id : null;
        $service->markAsRead($id, $userId);

        $this->dispatch('notification-updated');
        $this->dispatch('notify', message: 'Notification marked as read.', type: 'success');
    }

    public function markAllRead(NotificationService $service): void
    {
        $user = Auth::user();
        $userId = $user && $user->role !== 'super_admin' ? $user->id : null;
        $service->markAllAsRead($userId);

        $this->dispatch('notification-updated');
        $this->dispatch('notify', message: 'All notifications marked as read.', type: 'success');
    }

    public function render()
    {
        $user = Auth::user();
        
        $query = SystemNotification::query();

        if ($user && $user->role !== 'super_admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereNull('user_id');
            });
        }

        $unreadCount = (clone $query)->where('status', 'unread')->count();
        $recentNotifications = $query->latest()->limit(5)->get();

        return view('livewire.notifications.header-bell', [
            'unreadCount' => $unreadCount,
            'recentNotifications' => $recentNotifications,
        ]);
    }
}
