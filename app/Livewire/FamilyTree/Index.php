<?php

namespace App\Livewire\FamilyTree;

use Livewire\Component;
use App\Services\FamilyTreeService;
use App\Models\Person;

class Index extends Component
{
    public ?int $rootPersonId = null;
    public string $search = '';
    public int $maxGenerations = 3;

    public ?Person $selectedNodePerson = null;
    public bool $showProfileModal = false;

    public function mount(?int $root = null): void
    {
        $this->rootPersonId = $root;
    }

    public function selectRootPerson(int $id): void
    {
        $this->rootPersonId = $id;
        $this->search = '';
    }

    public function viewPersonProfile(int $id): void
    {
        $this->selectedNodePerson = Person::with(['father', 'mother'])->find($id);
        $this->showProfileModal = true;
    }

    public function render(FamilyTreeService $treeService)
    {
        $treeData = $treeService->getTreeData($this->rootPersonId, $this->maxGenerations);
        
        $searchResults = [];
        if (strlen($this->search) >= 2) {
            $searchResults = Person::where('first_name', 'like', "%{$this->search}%")
                ->orWhere('last_name', 'like', "%{$this->search}%")
                ->take(6)
                ->get();
        }

        return view('livewire.family-tree.index', compact('treeData', 'searchResults'))
            ->layout('components.layouts.app', ['title' => 'Interactive Family Tree']);
    }
}
