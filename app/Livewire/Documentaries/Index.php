<?php

namespace App\Livewire\Documentaries;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Documentary;
use App\Models\Person;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showFormModal = false;
    public bool $showViewModal = false;
    public bool $showDeleteModal = false;

    public ?int $editingDocumentaryId = null;
    public ?int $deletingDocumentaryId = null;
    public ?Documentary $selectedDocumentary = null;

    public ?int $person_id = null;
    public string $title = '';
    public string $content = '';
    public string $video_url = '';
    public string $status = 'published';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $user = auth()->user();
        if ($user && $user->role !== 'super_admin' && !$user->hasPermission('documentaries.create') && !$user->hasPermission('documentary.create')) {
            $this->dispatch('notify', message: 'You do not have permission to create documentaries.', type: 'error');
            return;
        }

        $this->resetValidation();
        $this->editingDocumentaryId = null;
        $this->title = '';
        $this->content = '';
        $this->video_url = '';
        $this->status = 'published';

        // Auto-assign person_id from authenticated user's person
        $userPerson = auth()->user()?->person;
        $this->person_id = $userPerson?->id;

        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $user = auth()->user();
        if ($user && $user->role !== 'super_admin' && !$user->hasPermission('documentaries.edit') && !$user->hasPermission('documentary.edit')) {
            $this->dispatch('notify', message: 'You do not have permission to edit documentaries.', type: 'error');
            return;
        }

        $doc = Documentary::findOrFail($id);
        $this->resetValidation();
        $this->editingDocumentaryId = $doc->id;
        $this->person_id = $doc->person_id; // Keep existing person_id
        $this->title = $doc->title;
        $this->content = $doc->content;
        $this->video_url = $doc->video_url ?? '';
        $this->status = $doc->status;

        $this->showFormModal = true;
    }

    public function openViewModal(int $id): void
    {
        $this->selectedDocumentary = Documentary::with(['person', 'creator'])->findOrFail($id);
        $this->showViewModal = true;
    }

    public function confirmDelete(int $id): void
    {
        $user = auth()->user();
        if ($user && $user->role !== 'super_admin' && !$user->hasPermission('documentaries.delete') && !$user->hasPermission('documentary.delete')) {
            $this->dispatch('notify', message: 'You do not have permission to delete documentaries.', type: 'error');
            return;
        }

        $this->deletingDocumentaryId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteDocumentary(): void
    {
        if (!$this->deletingDocumentaryId) {
            return;
        }

        $user = auth()->user();
        if ($user && $user->role !== 'super_admin' && !$user->hasPermission('documentaries.delete') && !$user->hasPermission('documentary.delete')) {
            $this->dispatch('notify', message: 'Unauthorized action.', type: 'error');
            $this->showDeleteModal = false;
            return;
        }

        $doc = Documentary::findOrFail($this->deletingDocumentaryId);
        $doc->delete();

        $this->showDeleteModal = false;
        $this->deletingDocumentaryId = null;
        $this->dispatch('notify', message: 'Documentary deleted successfully.', type: 'success');
    }

    public function saveDocumentary(): void
    {
        $user = auth()->user();
        $isEdit = !is_null($this->editingDocumentaryId);

        if ($isEdit) {
            if ($user && $user->role !== 'super_admin' && !$user->hasPermission('documentaries.edit') && !$user->hasPermission('documentary.edit')) {
                $this->dispatch('notify', message: 'Unauthorized to update documentary.', type: 'error');
                return;
            }
        } else {
            if ($user && $user->role !== 'super_admin' && !$user->hasPermission('documentaries.create') && !$user->hasPermission('documentary.create')) {
                $this->dispatch('notify', message: 'Unauthorized to create documentary.', type: 'error');
                return;
            }

            // Auto-assign authenticated user's person record
            $userPerson = $user?->person;
            if (!$userPerson) {
                $this->addError('person_id', 'Your account is not linked to a person record. Please contact the administrator.');
                return;
            }
            $this->person_id = $userPerson->id;
        }

        // Validate person_id resolution
        if (!$this->person_id || !Person::where('id', $this->person_id)->exists()) {
            $this->addError('person_id', 'Your account is not linked to a person record. Please contact the administrator.');
            return;
        }

        $this->validate([
            'person_id' => 'required|exists:persons,id',
            'title' => 'required|string|max:200',
            'content' => 'required|string|min:10',
            'video_url' => 'nullable|url',
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
        ]);

        if ($isEdit) {
            $doc = Documentary::findOrFail($this->editingDocumentaryId);
            $doc->update([
                'person_id' => $this->person_id,
                'title' => $this->title,
                'content' => $this->content,
                'video_url' => $this->video_url ?: null,
                'status' => $this->status,
            ]);

            $this->dispatch('notify', message: 'Documentary updated successfully.', type: 'success');
        } else {
            Documentary::create([
                'person_id' => $this->person_id,
                'title' => $this->title,
                'content' => $this->content,
                'video_url' => $this->video_url ?: null,
                'published_date' => now(),
                'created_by' => Auth::id(),
                'status' => $this->status,
            ]);

            $this->dispatch('notify', message: 'Documentary published successfully.', type: 'success');
        }

        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->reset(['title', 'content', 'video_url', 'status', 'editingDocumentaryId']);
        $this->resetValidation();
        
        $userPerson = auth()->user()?->person;
        $this->person_id = $userPerson?->id;
        $this->showFormModal = false;
    }

    public function render()
    {
        $query = Documentary::with(['person', 'creator'])->latest();

        if (!empty(trim($this->search))) {
            $searchTerm = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', $searchTerm)
                  ->orWhere('content', 'like', $searchTerm)
                  ->orWhereHas('person', function ($pq) use ($searchTerm) {
                      $pq->where('first_name', 'like', $searchTerm)
                         ->orWhere('last_name', 'like', $searchTerm);
                  });
            });
        }

        $documentaries = $query->paginate(6);
        $persons = Person::orderBy('first_name')->get();
        $userPerson = auth()->user()?->person;

        return view('livewire.documentaries.index', compact('documentaries', 'persons', 'userPerson'))
            ->layout('components.layouts.admin', ['title' => 'Oral History Documentaries']);
    }
}
