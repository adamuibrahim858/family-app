<?php

namespace App\Livewire\Children;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Child;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $wedlock = '';
    public string $adopted = '';

    public function render()
    {
        $query = Child::with(['person', 'marriage.husband.person', 'marriage.wife.person']);

        if ($this->search) {
            $search = $this->search;
            $query->whereHas('person', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($this->wedlock !== '') {
            $query->where('wedlock', (bool)$this->wedlock);
        }

        if ($this->adopted !== '') {
            $query->where('adopted', (bool)$this->adopted);
        }

        $children = $query->orderBy('birth_order', 'asc')->paginate(12);

        return view('livewire.children.index', compact('children'))
            ->layout('components.layouts.app', ['title' => 'Children Records']);
    }
}
