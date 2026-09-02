<?php

namespace App\Livewire\Galleries;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Gallery;
use App\Models\Person;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';

    // Upload Album Modal state & fields
    public bool $showUploadModal = false;
    public ?int $person_id = null;
    public string $title = '';
    public string $description = '';
    public array $photos = [];

    // Lightbox / Carousel Viewer Modal state & fields
    public bool $showGalleryModal = false;
    public ?int $selectedGalleryId = null;
    public ?Gallery $selectedGallery = null;
    public array $activeImages = [];
    public int $currentImageIndex = 0;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openUploadModal(): void
    {
        $this->resetValidation();
        $this->reset(['person_id', 'title', 'description', 'photos']);
        $this->showUploadModal = true;
    }

    public function saveGallery(): void
    {
        $this->validate([
            'person_id' => 'required|exists:persons,id',
            'title' => 'required|string|max:150',
            'photos.*' => 'image|max:5120',
        ]);

        $uploadedPaths = [];
        foreach ($this->photos as $photo) {
            $path = $photo->store('galleries', 'public');
            $uploadedPaths[] = Storage::url($path);
        }

        Gallery::create([
            'person_id' => $this->person_id,
            'title' => $this->title,
            'description' => $this->description,
            'photos' => $uploadedPaths,
            'cover_photo' => $uploadedPaths[0] ?? null,
            'created_by' => Auth::id(),
        ]);

        $this->showUploadModal = false;
        $this->reset(['person_id', 'title', 'description', 'photos']);
        $this->dispatch('notify', message: 'Gallery album created successfully.');
    }

    public function deleteGallery(int $id): void
    {
        $user = auth()->user();
        if ($user && $user->role !== 'super_admin' && !$user->hasPermission('galleries.delete') && !$user->hasPermission('gallery.delete')) {
            $this->dispatch('notify', message: 'Unauthorized action.', type: 'error');
            return;
        }

        $gallery = Gallery::findOrFail($id);
        $gallery->delete();

        // If the deleted gallery is currently open, close the viewer modal
        if ($this->selectedGalleryId === $id) {
            $this->closeGalleryModal();
        }

        $this->dispatch('notify', message: 'Gallery album deleted successfully.');
    }

    /**
     * Open Lightbox / Carousel viewer for a specific gallery
     */
    public function openGalleryModal(int $id): void
    {
        $gallery = Gallery::with(['person', 'media', 'creator'])->findOrFail($id);

        $this->selectedGalleryId = $gallery->id;
        $this->selectedGallery = $gallery;
        $this->activeImages = $gallery->images_list;
        $this->currentImageIndex = 0;
        $this->showGalleryModal = true;
    }

    /**
     * Close Lightbox / Carousel viewer
     */
    public function closeGalleryModal(): void
    {
        $this->showGalleryModal = false;
        $this->selectedGalleryId = null;
        $this->selectedGallery = null;
        $this->activeImages = [];
        $this->currentImageIndex = 0;
    }

    /**
     * Set active image index in viewer
     */
    public function selectImage(int $index): void
    {
        if (isset($this->activeImages[$index])) {
            $this->currentImageIndex = $index;
        }
    }

    /**
     * Go to next image in carousel (looping)
     */
    public function nextImage(): void
    {
        if (empty($this->activeImages)) {
            return;
        }
        $count = count($this->activeImages);
        $this->currentImageIndex = ($this.currentImageIndex + 1) % $count;
    }

    /**
     * Go to previous image in carousel (looping)
     */
    public function prevImage(): void
    {
        if (empty($this->activeImages)) {
            return;
        }
        $count = count($this->activeImages);
        $this->currentImageIndex = ($this.currentImageIndex - 1 + $count) % $count;
    }

    public function render()
    {
        $query = Gallery::with(['person', 'media'])->latest();

        if (!empty(trim($this->search))) {
            $searchTerm = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', $searchTerm)
                  ->orWhere('description', 'like', $searchTerm);
            });
        }

        $galleries = $query->paginate(8);
        $persons = Person::all();

        return view('livewire.galleries.index', compact('galleries', 'persons'))
            ->layout('components.layouts.admin', ['title' => 'Media Gallery']);
    }
}
