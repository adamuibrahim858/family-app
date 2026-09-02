<?php

namespace App\Livewire\Events;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Event;
use App\Models\EventAttendee;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $type = '';

    public bool $showModal = false;
    public bool $showDeleteModal = false;

    public ?int $editingEventId = null;
    public ?int $deletingEventId = null;

    public string $title = '';
    public string $event_type = 'reunion';
    public string $description = '';
    public ?string $starts_at = null;
    public ?string $ends_at = null;
    public string $location = '';
    public string $status = 'scheduled';

    public function updatingSearch(): void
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
        $this->reset(['title', 'event_type', 'description', 'starts_at', 'ends_at', 'location', 'status', 'editingEventId']);
        $this->event_type = 'reunion';
        $this->status = 'scheduled';
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $event = Event::findOrFail($id);

        $this->editingEventId = $event->id;
        $this->title = $event->title;
        $this->event_type = $event->type;
        $this->description = $event->description ?? '';
        $this->starts_at = $event->starts_at ? $event->starts_at->format('Y-m-d\TH:i') : null;
        $this->ends_at = $event->ends_at ? $event->ends_at->format('Y-m-d\TH:i') : null;
        $this->location = $event->location ?? '';
        $this->status = $event->status;

        $this->showModal = true;
    }

    public function saveEvent(NotificationService $service): void
    {
        $this->validate([
            'title' => 'required|string|max:150',
            'event_type' => 'required|in:birth,death,marriage,burial,reunion,anniversary,other',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date',
            'location' => 'required|string',
            'status' => 'required|in:scheduled,completed,cancelled',
        ]);

        if ($this->editingEventId) {
            $event = Event::findOrFail($this->editingEventId);
            $event->update([
                'title' => $this->title,
                'type' => $this->event_type,
                'description' => $this->description,
                'starts_at' => $this->starts_at,
                'ends_at' => $this->ends_at ?: null,
                'location' => $this->location,
                'status' => $this->status,
            ]);

            $this->dispatch('notify', message: 'Event updated successfully.', type: 'success');
        } else {
            $event = Event::create([
                'title' => $this->title,
                'type' => $this->event_type,
                'description' => $this->description,
                'starts_at' => $this->starts_at,
                'ends_at' => $this->ends_at ?: null,
                'location' => $this->location,
                'status' => $this->status,
                'created_by' => Auth::id(),
            ]);

            // Auto-broadcast notification to all users
            $startsFormatted = $event->starts_at ? $event->starts_at->format('M d, Y @ h:i A') : 'TBD';
            $service->broadcastToAll(
                "New Family Event: {$event->title}",
                "A new family event has been scheduled for {$startsFormatted} at {$event->location}.",
                ['type' => 'event', 'event_id' => $event->id]
            );

            $this->dispatch('notification-updated');
            $this->dispatch('notify', message: 'Event scheduled and notification broadcasted.', type: 'success');
        }

        $this->showModal = false;
        $this->reset(['title', 'event_type', 'description', 'starts_at', 'ends_at', 'location', 'status', 'editingEventId']);
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingEventId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteEvent(): void
    {
        if (!$this->deletingEventId) {
            return;
        }

        $event = Event::findOrFail($this->deletingEventId);
        $event->delete();

        $this->showDeleteModal = false;
        $this->deletingEventId = null;
        $this->dispatch('notify', message: 'Event deleted successfully.', type: 'success');
    }

    public function rsvp(int $eventId, string $rsvpStatus): void
    {
        EventAttendee::updateOrCreate([
            'event_id' => $eventId,
            'user_id' => Auth::id(),
        ], [
            'status' => $rsvpStatus,
        ]);

        $this->dispatch('notify', message: 'RSVP status updated to ' . ucfirst($rsvpStatus), type: 'success');
    }

    public function render()
    {
        $query = Event::with('attendees');

        if ($this->search) {
            $query->where('title', 'like', "%{$this->search}%");
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        $events = $query->latest()->paginate(6);

        return view('livewire.events.index', compact('events'))
            ->layout('components.layouts.admin', ['title' => 'Family Events & RSVPs']);
    }
}
