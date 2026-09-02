<?php

namespace App\Livewire\Husbands;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Husband;
use App\Models\Person;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public ?int $selectedPersonId = null;

    public function createHusband(): void
    {
        if (!$this->selectedPersonId) {
            $this->dispatch('notify', message: 'Please select a male person.', type: 'error');
            return;
        }

        Husband::firstOrCreate([
            'person_id' => $this->selectedPersonId,
        ], [
            'status' => 'active',
        ]);

        $this->selectedPersonId = null;
        $this->dispatch('notify', message: 'Husband record linked successfully.');
    }

    public function render()
    {
        $query = Husband::with(['person', 'marriages.wife.person']);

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

        $husbands = $query->paginate(12);

        $eligibleMalePersons = Person::where('gender', 'male')
            ->whereDoesntHave('husband')
            ->get();

        return view('livewire.husbands.index', compact('husbands', 'eligibleMalePersons'))
            ->layout('components.layouts.app', ['title' => 'Husbands Module']);
    }
}
