<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ActivityLog;

class ActivityLogs extends Component
{
    use WithPagination;

    public string $search = '';
    public string $action = '';

    public function render()
    {
        $query = ActivityLog::with('user');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($this->action) {
            $query->where('action', $this->action);
        }

        $logs = $query->latest()->paginate(20);

        return view('livewire.admin.activity-logs', compact('logs'))
            ->layout('components.layouts.app', ['title' => 'Activity Logs']);
    }
}
