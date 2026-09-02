<?php

namespace App\Livewire\Marriages;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Marriage;
use App\Models\Husband;
use App\Models\Wife;
use App\Models\Child;
use App\Models\Person;
use App\Services\MarriageService;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';
    public string $marriage_type = '';
    public string $status = '';

    // Modal Form state
    public bool $showModal = false;
    public ?Marriage $selectedMarriage = null;
    public ?int $husband_id = null;
    public ?int $wife_id = null;
    public string $type = 'traditional';
    public string $marriage_status = 'in_marriage';
    public ?string $marriage_date = null;
    public string $marriage_place = '';
    public ?float $dowry = null;
    public string $remarks = '';
    public $certificate = null;

    // Add Child Modal State
    public bool $showChildModal = false;
    public ?int $addChildMarriageId = null;
    public ?int $selectedChildPersonId = null;
    public bool $wedlock = true;
    public ?int $birth_order = 1;
    public bool $adopted = false;

    public function openCreateModal(): void
    {
        $this->reset(['husband_id', 'wife_id', 'type', 'marriage_status', 'marriage_date', 'marriage_place', 'dowry', 'remarks', 'certificate', 'selectedMarriage']);
        $this->showModal = true;
    }

    public function saveMarriage(MarriageService $service): void
    {
        $this->validate([
            'husband_id' => 'required|exists:husbands,id',
            'wife_id' => 'required|exists:wives,id',
            'type' => 'required|in:traditional,court,religious,customary',
            'marriage_status' => 'required|in:in_marriage,in_divorce,widowed',
            'certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $data = [
            'husband_id' => $this->husband_id,
            'wife_id' => $this->wife_id,
            'marriage_type' => $this->type,
            'status' => $this->marriage_status,
            'marriage_date' => $this->marriage_date ?: null,
            'marriage_place' => $this->marriage_place,
            'dowry' => $this->dowry,
            'remarks' => $this->remarks,
        ];

        if ($this->selectedMarriage) {
            $service->updateMarriage($this->selectedMarriage, $data, $this->certificate);
            $this->dispatch('notify', message: 'Marriage record updated.');
        } else {
            $service->createMarriage($data, $this->certificate);
            $this->dispatch('notify', message: 'Marriage record created successfully.');
        }

        $this->showModal = false;
    }

    public function openAddChildModal(int $marriageId): void
    {
        $this->addChildMarriageId = $marriageId;
        $this->showChildModal = true;
    }

    public function saveChild(): void
    {
        $this->validate([
            'selectedChildPersonId' => 'required|exists:persons,id',
            'birth_order' => 'required|integer|min:1',
        ]);

        Child::create([
            'marriage_id' => $this->addChildMarriageId,
            'person_id' => $this->selectedChildPersonId,
            'wedlock' => $this->wedlock,
            'birth_order' => $this->birth_order,
            'adopted' => $this->adopted,
            'status' => 'alive',
        ]);

        $this->showChildModal = false;
        $this->dispatch('notify', message: 'Child linked to marriage bond.');
    }

    public function render(MarriageService $service)
    {
        $filters = [
            'search' => $this->search,
            'marriage_type' => $this->marriage_type,
            'status' => $this->status,
        ];

        $marriages = $service->getFilteredMarriages($filters, 10);
        $husbands = Husband::with('person')->get();
        $wives = Wife::with('person')->get();
        $unlinkedPersons = Person::whereDoesntHave('childRecords')->get();

        return view('livewire.marriages.index', compact('marriages', 'husbands', 'wives', 'unlinkedPersons'))
            ->layout('components.layouts.app', ['title' => 'Marriages & Unions']);
    }
}
