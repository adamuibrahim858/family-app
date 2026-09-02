<?php

namespace App\Livewire\Notifications;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SystemNotification;
use App\Models\User;
use App\Models\Person;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public string $type = '';

    public bool $showModal = false;
    public bool $showViewModal = false;
    public bool $showDeleteModal = false;

    public ?SystemNotification $viewingNotification = null;
    public ?int $deletingNotificationId = null;

    public string $title = '';
    public string $body = '';
    public string $target = 'all';
    public ?int $user_id = null;
    public ?int $person_id = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingType(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->reset(['title', 'body', 'target', 'user_id', 'person_id']);
        $this->target = 'all';
        $this->showModal = true;
    }

    public function sendNotification(NotificationService $service): void
    {
        $this->validate([
            'title' => 'required|string|max:150',
            'body' => 'required|string|min:3',
            'target' => 'required|in:all,user,person',
            'user_id' => 'required_if:target,user|nullable|exists:users,id',
            'person_id' => 'required_if:target,person|nullable|exists:persons,id',
        ]);

        if ($this->target === 'user' && $this->user_id) {
            $service->sendToUser($this->user_id, $this->title, $this->body, ['type' => 'general']);
            $this->dispatch('notify', message: 'Notification sent to user.', type: 'success');
        } elseif ($this->target === 'person' && $this->person_id) {
            $service->sendToPerson($this->person_id, $this->title, $this->body, ['type' => 'general']);
            $this->dispatch('notify', message: 'Notification sent to person record.', type: 'success');
        } else {
            $count = $service->broadcastToAll($this->title, $this->body, ['type' => 'general']);
            $this->dispatch('notify', message: "Broadcast sent to {$count} users.", type: 'success');
        }

        $this->showModal = false;
        $this->dispatch('notification-updated');
    }

    public function viewNotification(int $id, NotificationService $service): void
    {
        $user = Auth::user();
        $query = SystemNotification::with(['user', 'person']);
        
        if ($user && $user->role !== 'super_admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereNull('user_id')
                  ->orWhere('created_by', $user->id);
            });
        }

        $notification = $query->findOrFail($id);

        if ($notification->status === 'unread') {
            $service->markAsRead($notification->id);
            $notification->refresh();
            $this->dispatch('notification-updated');
        }

        $this->viewingNotification = $notification;
        $this->showViewModal = true;
    }

    public function markRead(int $id, NotificationService $service): void
    {
        $user = Auth::user();
        $userId = $user && $user->role !== 'super_admin' ? $user->id : null;
        
        $service->markAsRead($id, $userId);
        
        $this->dispatch('notification-updated');
        $this->dispatch('notify', message: 'Notification marked as read.', type: 'success');
    }

    public function markUnread(int $id, NotificationService $service): void
    {
        $user = Auth::user();
        $userId = $user && $user->role !== 'super_admin' ? $user->id : null;
        
        $service->markAsUnread($id, $userId);
        
        $this->dispatch('notification-updated');
        $this->dispatch('notify', message: 'Notification marked as unread.', type: 'info');
    }

    public function markAllRead(NotificationService $service): void
    {
        $user = Auth::user();
        $userId = $user && $user->role !== 'super_admin' ? $user->id : null;
        
        $count = $service->markAllAsRead($userId);
        
        $this->dispatch('notification-updated');
        $this->dispatch('notify', message: "Marked {$count} notifications as read.", type: 'success');
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingNotificationId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteNotification(): void
    {
        if (!$this->deletingNotificationId) {
            return;
        }

        $user = Auth::user();
        $query = SystemNotification::where('id', $this->deletingNotificationId);

        if ($user && $user->role !== 'super_admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('created_by', $user->id);
            });
        }

        $notification = $query->first();

        if ($notification) {
            $notification->delete();
            $this->dispatch('notification-updated');
            $this->dispatch('notify', message: 'Notification deleted successfully.', type: 'success');
        } else {
            $this->dispatch('notify', message: 'Unauthorized to delete notification.', type: 'error');
        }

        $this->showDeleteModal = false;
        $this->deletingNotificationId = null;
    }

    public function render()
    {
        $user = Auth::user();
        
        $query = SystemNotification::with(['user', 'person']);

        if ($user && $user->role !== 'super_admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereNull('user_id')
                  ->orWhere('created_by', $user->id);
            });
        }

        $totalCount = (clone $query)->count();
        $unreadCount = (clone $query)->where('status', 'unread')->count();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', "%{$this->search}%")
                  ->orWhere('body', 'like', "%{$this->search}%");
            });
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        $notifications = $query->latest()->paginate(10);
        $users = User::orderBy('name')->get();
        $persons = Person::orderBy('first_name')->limit(100)->get();

        return view('livewire.notifications.index', compact(
            'notifications',
            'users',
            'persons',
            'totalCount',
            'unreadCount'
        ))->layout('components.layouts.admin', ['title' => 'Notification Center']);
    }
}
