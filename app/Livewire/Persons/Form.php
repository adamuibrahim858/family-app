<?php

namespace App\Livewire\Persons;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Person;
use App\Services\PersonService;

class Form extends Component
{
    use WithFileUploads;

    public ?Person $person = null;
    public bool $isEdit = false;

    public string $title = '';
    public string $first_name = '';
    public string $middle_name = '';
    public string $last_name = '';
    public string $gender = 'male';
    public ?string $date_of_birth = null;
    public ?string $date_of_death = null;
    public string $place_of_birth = '';
    public string $nationality = 'Nigerian';
    public string $state = '';
    public string $lga = '';
    public string $village = '';
    public string $home_address = '';
    public string $current_address = '';
    public string $occupation = '';
    public string $company = '';
    public string $phone = '';
    public string $email = '';
    public string $religion = '';
    public string $tribe = '';
    public string $marital_status = 'single';
    public string $blood_group = '';
    public string $genotype = '';
    public string $biography = '';
    public $passport = null;
    public ?int $father_id = null;
    public ?int $mother_id = null;
    public string $status = 'alive';

    public function mount(?Person $person = null): void
    {
        if ($person && $person->exists) {
            $this->person = $person;
            $this->isEdit = true;

            $this->title = $person->title ?? '';
            $this->first_name = $person->first_name;
            $this->middle_name = $person->middle_name ?? '';
            $this->last_name = $person->last_name;
            $this->gender = $person->gender;
            $this->date_of_birth = $person->date_of_birth ? $person->date_of_birth->format('Y-m-d') : null;
            $this->date_of_death = $person->date_of_death ? $person->date_of_death->format('Y-m-d') : null;
            $this->place_of_birth = $person->place_of_birth ?? '';
            $this->nationality = $person->nationality ?? 'Nigerian';
            $this->state = $person->state ?? '';
            $this->lga = $person->lga ?? '';
            $this->village = $person->village ?? '';
            $this->home_address = $person->home_address ?? '';
            $this->current_address = $person->current_address ?? '';
            $this->occupation = $person->occupation ?? '';
            $this->company = $person->company ?? '';
            $this->phone = $person->phone ?? '';
            $this->email = $person->email ?? '';
            $this->religion = $person->religion ?? '';
            $this->tribe = $person->tribe ?? '';
            $this->marital_status = $person->marital_status;
            $this->blood_group = $person->blood_group ?? '';
            $this->genotype = $person->genotype ?? '';
            $this->biography = $person->biography ?? '';
            $this->father_id = $person->father_id;
            $this->mother_id = $person->mother_id;
            $this->status = $person->status;
        }
    }

    protected function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'date_of_death' => 'nullable|date',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:30',
            'marital_status' => 'required|in:single,married,divorced,widowed,separated',
            'status' => 'required|in:alive,dead,unknown',
            'passport' => 'nullable|image|max:2048',
        ];
    }

    public function save(PersonService $service)
    {
        $validated = $this->validate();

        $data = [
            'title' => $this->title,
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth ?: null,
            'date_of_death' => $this->date_of_death ?: null,
            'place_of_birth' => $this->place_of_birth,
            'nationality' => $this->nationality,
            'state' => $this->state,
            'lga' => $this->lga,
            'village' => $this->village,
            'home_address' => $this->home_address,
            'current_address' => $this->current_address,
            'occupation' => $this->occupation,
            'company' => $this->company,
            'phone' => $this->phone,
            'email' => $this->email,
            'religion' => $this->religion,
            'tribe' => $this->tribe,
            'marital_status' => $this->marital_status,
            'blood_group' => $this->blood_group ?: null,
            'genotype' => $this->genotype ?: null,
            'biography' => $this->biography,
            'father_id' => $this->father_id ?: null,
            'mother_id' => $this->mother_id ?: null,
            'status' => $this->status,
        ];

        if ($this->isEdit) {
            $service->updatePerson($this->person, $data, $this->passport);
            $this->dispatch('notify', message: 'Person updated successfully.');
        } else {
            $service->createPerson($data, $this->passport);
            $this->dispatch('notify', message: 'Person created successfully.');
        }

        return redirect()->route('admin.family.persons.index');
    }

    public function render()
    {
        $fathers = Person::where('gender', 'male')->get();
        $mothers = Person::where('gender', 'female')->get();

        return view('livewire.persons.form', compact('fathers', 'mothers'))
            ->layout('components.layouts.app', ['title' => $this->isEdit ? 'Edit Person' : 'Add Person']);
    }
}
