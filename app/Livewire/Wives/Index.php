<?php

namespace App\Livewire\Wives;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Wife;
use App\Models\Person;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public ?int $selectedPersonId = null;

    public function createWife(): void
    {
        if (!$this->selectedPersonId) {
            $this->dispatch('notify', message: 'Please select a female person.', type: 'error');
            return;
        }

        Wife::firstOrCreate([
            'person_id' => $this->selectedPersonId,
        ], [
            'status' => 'active',
        ]);

        $this->selectedPersonId = null;
        $this->dispatch('notify', message: 'Wife record linked successfully.');
    }

    public function render()
    {
        $query = Wife::with(['person', 'marriages.husband.person']);

        if ($this->search) {
            $search = $this->search;
            $query->whereHas('person', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        $wives = $query->paginate(12);

        $eligibleFemalePersons = Person::where('gender', 'female')
            ->whereDoesntHave('wife')
            ->get();

        return view('livewire.wives.index', compact('wives', 'eligibleFemalePersons'))
            ->layout('components.layouts.app', ['title' => 'Wives Module']);
    }
}
