<?php

namespace App\Livewire\Persons;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Services\PersonService;
use App\Services\ReportService;
use App\Models\Person;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';
    public string $gender = '';
    public string $status = '';
    public string $marital_status = '';
    public string $state = '';
    public string $trashed = '';
    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';

    public array $selectedPersons = [];
    public bool $selectAll = false;

    protected $queryString = ['search', 'gender', 'status', 'marital_status'];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $this->selectedPersons = Person::pluck('id')->map(fn($id) => (string)$id)->toArray();
        } else {
            $this->selectedPersons = [];
        }
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function deletePerson(int $id, PersonService $service): void
    {
        $person = Person::findOrFail($id);
        $service->deletePerson($person);
        $this->dispatch('notify', message: 'Person moved to trash.');
    }

    public function restorePerson(int $id, PersonService $service): void
    {
        $service->restorePerson($id);
        $this->dispatch('notify', message: 'Person restored successfully.');
    }

    public function forceDeletePerson(int $id, PersonService $service): void
    {
        $service->forceDeletePerson($id);
        $this->dispatch('notify', message: 'Person permanently deleted.');
    }

    public function bulkDelete(PersonService $service): void
    {
        foreach ($this->selectedPersons as $id) {
            $person = Person::find($id);
            if ($person) {
                $service->deletePerson($person);
            }
        }
        $this->selectedPersons = [];
        $this->selectAll = false;
        $this->dispatch('notify', message: 'Selected persons deleted.');
    }

    public function exportCsv(ReportService $reportService)
    {
        $report = $reportService->generateReportData('persons');
        $csvContent = $reportService->exportCsv($report);

        return response()->streamDownload(function () use ($csvContent) {
            echo $csvContent;
        }, 'persons-export-' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    public function render(PersonService $service)
    {
        $filters = [
            'search' => $this->search,
            'gender' => $this->gender,
            'status' => $this->status,
            'marital_status' => $this->marital_status,
            'state' => $this->state,
            'trashed' => $this->trashed,
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        $persons = $service->getFilteredPersons($filters, 12);

        return view('livewire.persons.index', compact('persons'))
            ->layout('components.layouts.app', ['title' => 'Persons Management']);
    }
}
