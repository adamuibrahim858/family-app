<?php

namespace App\Livewire\Histories;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\FamilyHistory;
use App\Models\Person;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';

    // Modal states
    public bool $showFormModal = false;
    public bool $showViewModal = false;
    public bool $showDeleteModal = false;

    // Form fields
    public ?int $editingHistoryId = null;
    public string $title = '';
    public string $content = '';
    public $image = null; // Temporary upload instance
    public ?string $existingImage = null;

    // Viewing & Deleting models/ids
    public ?FamilyHistory $selectedHistory = null;
    public ?int $deletingHistoryId = null;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }

    protected $messages = [
        'title.required' => 'Please enter a title for the family history.',
        'content.required' => 'The history content/narrative cannot be empty.',
        'image.image' => 'The uploaded file must be an image.',
        'image.mimes' => 'Allowed image formats are JPG, JPEG, PNG, and WEBP.',
        'image.max' => 'The image file size must not exceed 5MB.',
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $user = auth()->user();
        if ($user && $user->role !== 'super_admin' && !$user->hasPermission('histories.create') && !$user->hasPermission('history.create')) {
            $this->dispatch('notify', message: 'You do not have permission to create family histories.', type: 'error');
            return;
        }

        $this->resetValidation();
        $this->reset(['title', 'content', 'image', 'existingImage', 'editingHistoryId']);
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $user = auth()->user();
        if ($user && $user->role !== 'super_admin' && !$user->hasPermission('histories.edit') && !$user->hasPermission('history.edit') && !$user->hasPermission('histories.update')) {
            $this->dispatch('notify', message: 'You do not have permission to edit family histories.', type: 'error');
            return;
        }

        $history = FamilyHistory::findOrFail($id);
        $this->resetValidation();
        $this->editingHistoryId = $history->id;
        $this->title = $history->title;
        $this->content = $history->content;
        $this->existingImage = $history->image;
        $this->image = null;
        $this->showFormModal = true;
    }

    public function openViewModal(int $id): void
    {
        $this->selectedHistory = FamilyHistory::with(['person', 'creator'])->findOrFail($id);
        $this->showViewModal = true;
    }

    public function confirmDelete(int $id): void
    {
        $user = auth()->user();
        if ($user && $user->role !== 'super_admin' && !$user->hasPermission('histories.delete') && !$user->hasPermission('history.delete')) {
            $this->dispatch('notify', message: 'You do not have permission to delete family histories.', type: 'error');
            return;
        }

        $this->deletingHistoryId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteHistory(): void
    {
        if (!$this->deletingHistoryId) {
            return;
        }

        $user = auth()->user();
        if ($user && $user->role !== 'super_admin' && !$user->hasPermission('histories.delete') && !$user->hasPermission('history.delete')) {
            $this->dispatch('notify', message: 'Unauthorized action.', type: 'error');
            $this->showDeleteModal = false;
            return;
        }

        $history = FamilyHistory::findOrFail($this->deletingHistoryId);
        
        // Soft delete record
        $history->delete();

        $this->showDeleteModal = false;
        $this->deletingHistoryId = null;
        $this->dispatch('notify', message: 'Family history deleted successfully.', type: 'success');
    }

    public function saveHistory(): void
    {
        $user = auth()->user();
        $isEdit = !is_null($this->editingHistoryId);

        if ($isEdit) {
            if ($user && $user->role !== 'super_admin' && !$user->hasPermission('histories.edit') && !$user->hasPermission('history.edit') && !$user->hasPermission('histories.update')) {
                $this->dispatch('notify', message: 'Unauthorized to update history.', type: 'error');
                return;
            }
        } else {
            if ($user && $user->role !== 'super_admin' && !$user->hasPermission('histories.create') && !$user->hasPermission('history.create')) {
                $this->dispatch('notify', message: 'Unauthorized to create history.', type: 'error');
                return;
            }
        }

        $this->validate();

        if ($isEdit) {
            $history = FamilyHistory::findOrFail($this->editingHistoryId);
            $imagePath = $history->image;

            if ($this->image) {
                // Upload replacement image first
                $newPath = $this->image->store('family-histories', 'public');
                // Remove old image file only after successful replacement upload
                if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $newPath;
            }

            $history->update([
                'title' => $this->title,
                'content' => $this->content,
                'image' => $imagePath,
            ]);

            $this->dispatch('notify', message: 'Family history updated successfully.', type: 'success');
        } else {
            $imagePath = $this->image ? $this->image->store('family-histories', 'public') : null;
            $personId = $this->resolvePersonId();

            FamilyHistory::create([
                'person_id' => $personId,
                'title' => $this->title,
                'content' => $this->content,
                'image' => $imagePath,
                'created_by' => Auth::id(),
                'status' => 'published',
            ]);

            $this->dispatch('notify', message: 'Family history created successfully.', type: 'success');
        }

        $this->showFormModal = false;
        $this->reset(['title', 'content', 'image', 'existingImage', 'editingHistoryId']);
    }

    /**
     * Resolve person_id from authenticated user
     */
    protected function resolvePersonId(): ?int
    {
        $user = auth()->user();
        if (!$user) {
            return null;
        }

        // 1. Try matching Person record with same email as user
        if (!empty($user->email)) {
            $personByEmail = Person::where('email', $user->email)->first();
            if ($personByEmail) {
                return $personByEmail->id;
            }
        }

        // 2. Try matching Person record with same ID as user
        $personById = Person::find($user->id);
        if ($personById) {
            return $personById->id;
        }

        // 3. Fallback: check if user created a person record
        $personByCreator = Person::where('created_by', $user->id)->first();
        if ($personByCreator) {
            return $personByCreator->id;
        }

        // 4. Return null if no linked person (nullable foreign key)
        return null;
    }

    public function render()
    {
        $query = FamilyHistory::with(['person', 'creator'])->latest();

        if (!empty(trim($this->search))) {
            $searchTerm = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', $searchTerm)
                  ->orWhere('content', 'like', $searchTerm);
            });
        }

        $histories = $query->paginate(9);

        return view('livewire.histories.index', compact('histories'))
            ->layout('components.layouts.admin', ['title' => 'Family Histories']);
    }
}
