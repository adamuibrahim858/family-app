<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AuditLog;

class AuditLogs extends Component
{
    use WithPagination;

    public string $search = '';
    public string $action = '';

    public function render()
    {
        $query = AuditLog::with('user');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('event', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($this->action) {
            $query->where('event', $this->action);
        }

        $logs = $query->latest()->paginate(20);

        return view('livewire.admin.audit-logs', compact('logs'))
            ->layout('components.layouts.app', ['title' => 'Audit Logs']);
    }
}
