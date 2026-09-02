<?php

namespace App\Livewire\Persons;

use Livewire\Component;
use App\Models\Person;

class Show extends Component
{
    public Person $person;

    public function mount(Person $person): void
    {
        $this->person = $person->load(['father', 'mother', 'fatheredChildren', 'motheredChildren', 'husband.marriages.wife.person', 'wife.marriages.husband.person', 'galleries', 'documentaries']);
    }

    public function render()
    {
        return view('livewire.persons.show')
            ->layout('components.layouts.app', ['title' => $this->person->full_name]);
    }
}
