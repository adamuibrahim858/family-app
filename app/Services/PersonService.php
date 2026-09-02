<?php

namespace App\Services;

use App\Models\Person;
use App\Models\Husband;
use App\Models\Wife;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class PersonService
{
    public function __construct(protected AuditService $auditService) {}

    public function getFilteredPersons(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Person::with(['father', 'mother', 'husband', 'wife']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('village', 'like', "%{$search}%")
                  ->orWhere('occupation', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['marital_status'])) {
            $query->where('marital_status', $filters['marital_status']);
        }

        if (!empty($filters['state'])) {
            $query->where('state', $filters['state']);
        }

        if (!empty($filters['lga'])) {
            $query->where('lga', $filters['lga']);
        }

        if (!empty($filters['village'])) {
            $query->where('village', $filters['village']);
        }

        if (!empty($filters['trashed']) && $filters['trashed'] === 'only') {
            $query->onlyTrashed();
        } elseif (!empty($filters['trashed']) && $filters['trashed'] === 'with') {
            $query->withTrashed();
        }

        $sortField = $filters['sort_field'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';

        return $query->orderBy($sortField, $sortDirection)->paginate($perPage);
    }

    public function createPerson(array $data, ?UploadedFile $passport = null): Person
    {
        if ($passport) {
            $path = $passport->store('passports', 'public');
            $data['passport'] = Storage::url($path);
        }

        $data['created_by'] = Auth::id();

        $person = Person::create($data);

        // Auto-assign husband/wife record if married or gender specified
        if ($person->gender === 'male') {
            Husband::firstOrCreate(['person_id' => $person->id], ['status' => 'active']);
        } elseif ($person->gender === 'female') {
            Wife::firstOrCreate(['person_id' => $person->id], ['status' => 'active']);
        }

        $this->auditService->logActivity('Created Person', $person, $person->toArray());
        $this->auditService->logAudit($person, 'created', null, $person->toArray());

        return $person;
    }

    public function updatePerson(Person $person, array $data, ?UploadedFile $passport = null): Person
    {
        $oldValues = $person->toArray();

        if ($passport) {
            if ($person->passport && Storage::disk('public')->exists(str_replace('/storage/', '', $person->passport))) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $person->passport));
            }
            $path = $passport->store('passports', 'public');
            $data['passport'] = Storage::url($path);
        }

        $person->update($data);

        // Ensure husband/wife role alignment
        if ($person->gender === 'male') {
            Husband::firstOrCreate(['person_id' => $person->id], ['status' => 'active']);
        } elseif ($person->gender === 'female') {
            Wife::firstOrCreate(['person_id' => $person->id], ['status' => 'active']);
        }

        $this->auditService->logActivity('Updated Person', $person, $data);
        $this->auditService->logAudit($person, 'updated', $oldValues, $person->toArray());

        return $person;
    }

    public function deletePerson(Person $person): bool
    {
        $oldValues = $person->toArray();
        $deleted = $person->delete();

        $this->auditService->logActivity('Deleted Person', $person);
        $this->auditService->logAudit($person, 'deleted', $oldValues, null);

        return $deleted;
    }

    public function restorePerson(int $id): Person
    {
        $person = Person::withTrashed()->findOrFail($id);
        $person->restore();

        $this->auditService->logActivity('Restored Person', $person);
        $this->auditService->logAudit($person, 'restored', null, $person->toArray());

        return $person;
    }

    public function forceDeletePerson(int $id): bool
    {
        $person = Person::withTrashed()->findOrFail($id);
        
        if ($person->passport && Storage::disk('public')->exists(str_replace('/storage/', '', $person->passport))) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $person->passport));
        }

        $this->auditService->logActivity('Force Deleted Person', $person);
        return $person->forceDelete();
    }
}
