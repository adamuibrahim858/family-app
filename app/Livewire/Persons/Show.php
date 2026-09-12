<?php

namespace App\Livewire\Persons;

use Livewire\Component;
use App\Models\Person;
use App\Services\AuditService;
use Illuminate\Support\Collection;

class Show extends Component
{
    public Person $person;

    // Parent assignment / update modal state
    public bool $showParentModal = false;
    public ?string $parentType = null; // 'father' or 'mother'
    public ?int $selectedParentId = null;
    public string $parentSearch = '';

    public function mount(Person $person): void
    {
        $this->person = $person->load([
            'father',
            'mother',
            'fatheredChildren',
            'motheredChildren',
            'husband.marriages.wife.person',
            'wife.marriages.husband.person',
            'galleries',
            'documentaries'
        ]);
    }

    public function openAssignModal(string $type): void
    {
        if (!in_array($type, ['father', 'mother'])) {
            return;
        }

        $this->resetErrorBag();
        $this->parentType = $type;
        $this->parentSearch = '';

        // If parent already exists, pre-select them for easy review or replacement
        $existingParentId = $this->person->{$type . '_id'};
        $this->selectedParentId = $existingParentId ?: null;

        $this->showParentModal = true;
    }

    public function closeParentModal(): void
    {
        $this->showParentModal = false;
        $this->parentType = null;
        $this->selectedParentId = null;
        $this->parentSearch = '';
        $this->resetErrorBag();
    }

    public function selectParent(int $id): void
    {
        $this->selectedParentId = $id;
        $this->resetErrorBag('selectedParentId');
    }

    public function saveParent(AuditService $auditService): void
    {
        abort_unless(auth()->user() && auth()->user()->hasPermission('persons.update'), 403, 'Unauthorized action.');

        if (!in_array($this->parentType, ['father', 'mother'])) {
            $this->addError('selectedParentId', 'Invalid parent relationship.');
            return;
        }

        if (!$this->selectedParentId) {
            $this->addError('selectedParentId', 'Please select a person to assign as ' . $this->parentType . '.');
            return;
        }

        $candidate = Person::find($this->selectedParentId);
        if (!$candidate) {
            $this->addError('selectedParentId', 'Selected person does not exist.');
            return;
        }

        // Prevent self-assignment
        if ($candidate->id === $this->person->id) {
            $this->addError('selectedParentId', 'A person cannot be assigned as their own parent.');
            return;
        }

        // Prevent biological children from being assigned as parents (avoid circular lineage)
        $childrenIds = Person::where('father_id', $this->person->id)
            ->orWhere('mother_id', $this->person->id)
            ->pluck('id');

        if ($childrenIds->contains($candidate->id)) {
            $this->addError('selectedParentId', 'A biological child cannot be assigned as a parent.');
            return;
        }

        // Validate appropriate gender
        if ($this->parentType === 'father' && $candidate->gender !== 'male') {
            $this->addError('selectedParentId', 'The father must be a male person.');
            return;
        }

        if ($this->parentType === 'mother' && $candidate->gender !== 'female') {
            $this->addError('selectedParentId', 'The mother must be a female person.');
            return;
        }

        $field = $this->parentType === 'father' ? 'father_id' : 'mother_id';
        $isUpdate = !empty($this->person->{$field});
        $oldValues = $this->person->toArray();

        $this->person->{$field} = $candidate->id;
        $this->person->save();

        // Audit & Activity Logging
        $action = ($isUpdate ? 'Updated ' : 'Assigned ') . ucfirst($this->parentType);
        $auditService->logActivity($action, $this->person, [
            $field => $candidate->id,
            'parent_name' => $candidate->full_name,
        ]);
        $auditService->logAudit($this->person, 'updated', $oldValues, $this->person->toArray());

        // Refresh relations
        $this->person->load([
            'father',
            'mother',
            'fatheredChildren',
            'motheredChildren',
            'husband.marriages.wife.person',
            'wife.marriages.husband.person',
            'galleries',
            'documentaries'
        ]);

        $savedType = ucfirst($this->parentType);
        $this->closeParentModal();

        $this->dispatch('notify', 
            message: "{$savedType} " . ($isUpdate ? 'updated' : 'assigned') . " successfully.", 
            type: 'success'
        );
    }

    public function removeParent(string $type, AuditService $auditService): void
    {
        abort_unless(auth()->user() && auth()->user()->hasPermission('persons.update'), 403, 'Unauthorized action.');

        if (!in_array($type, ['father', 'mother'])) {
            return;
        }

        $field = $type === 'father' ? 'father_id' : 'mother_id';
        if (empty($this->person->{$field})) {
            return;
        }

        $oldValues = $this->person->toArray();
        $this->person->{$field} = null;
        $this->person->save();

        $auditService->logActivity('Unassigned ' . ucfirst($type), $this->person, [$field => null]);
        $auditService->logAudit($this->person, 'updated', $oldValues, $this->person->toArray());

        $this->person->load([
            'father',
            'mother',
            'fatheredChildren',
            'motheredChildren',
            'husband.marriages.wife.person',
            'wife.marriages.husband.person',
            'galleries',
            'documentaries'
        ]);

        $this->dispatch('notify', 
            message: ucfirst($type) . ' unassigned successfully.', 
            type: 'info'
        );
    }

    public function getAvailableParentsProperty(): Collection
    {
        if (!$this->showParentModal || !$this->parentType) {
            return collect();
        }

        $targetGender = $this->parentType === 'father' ? 'male' : 'female';

        // Direct children IDs to exclude
        $childrenIds = Person::where('father_id', $this->person->id)
            ->orWhere('mother_id', $this->person->id)
            ->pluck('id');

        $query = Person::where('id', '!=', $this->person->id)
            ->whereNotIn('id', $childrenIds)
            ->where('gender', $targetGender);

        if (!empty(trim($this->parentSearch))) {
            $search = trim($this->parentSearch);
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('occupation', 'like', "%{$search}%")
                  ->orWhere('village', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('first_name')->limit(12)->get();
    }

    public function getSelectedParentModelProperty(): ?Person
    {
        if (!$this->selectedParentId) {
            return null;
        }

        return Person::find($this->selectedParentId);
    }

    public function render()
    {
        return view('livewire.persons.show', [
            'availableParents' => $this->availableParents,
            'selectedParentModel' => $this->selectedParentModel,
        ])->layout('components.layouts.app', ['title' => $this->person->full_name]);
    }
}

