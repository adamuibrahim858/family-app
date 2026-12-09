<?php

namespace App\Repositories;

use App\Models\Person;
use Illuminate\Pagination\LengthAwarePaginator;

class PersonRepository
{
    public function getAllPaginated(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = Person::with(['father', 'mother']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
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

        $resolvedPerPage = isset($filters['per_page']) ? (int) $filters['per_page'] : $perPage;
        $resolvedPerPage = max(1, min(100, $resolvedPerPage));

        return $query->paginate($resolvedPerPage);
    }

    public function create(array $data): Person
    {
        return Person::create($data);
    }

    public function findById(int $id): Person
    {
        return Person::with(['father', 'mother', 'husband.marriages.wife.person', 'wife.marriages.husband.person', 'galleries', 'documentaries'])->findOrFail($id);
    }

    public function update(int $id, array $data): Person
    {
        $person = Person::findOrFail($id);
        $person->update($data);
        return $person;
    }

    public function delete(int $id): bool
    {
        $person = Person::findOrFail($id);
        return $person->delete();
    }

    public function getParents(int $id): array
    {
        $person = Person::with(['father', 'mother'])->findOrFail($id);
        return [
            'father' => $person->father,
            'mother' => $person->mother,
        ];
    }

    public function getChildren(int $id): \Illuminate\Database\Eloquent\Collection
    {
        $person = Person::findOrFail($id);
        if ($person->gender === 'male') {
            return Person::where('father_id', $id)->get();
        } else {
            return Person::where('mother_id', $id)->get();
        }
    }

    public function getSpouses(int $id): array
    {
        $person = Person::with(['husband.marriages.wife.person', 'wife.marriages.husband.person'])->findOrFail($id);
        $spouses = [];

        if ($person->husband) {
            foreach ($person->husband->marriages as $marriage) {
                if ($marriage->wife && $marriage->wife->person) {
                    $spouses[] = [
                        'marriage_id' => $marriage->id,
                        'marriage_type' => $marriage->marriage_type,
                        'status' => $marriage->status,
                        'spouse' => $marriage->wife->person,
                    ];
                }
            }
        }

        if ($person->wife) {
            foreach ($person->wife->marriages as $marriage) {
                if ($marriage->husband && $marriage->husband->person) {
                    $spouses[] = [
                        'marriage_id' => $marriage->id,
                        'marriage_type' => $marriage->marriage_type,
                        'status' => $marriage->status,
                        'spouse' => $marriage->husband->person,
                    ];
                }
            }
        }

        return $spouses;
    }

    public function getFamilyTree(int $id, int $depth = 3): array
    {
        $person = Person::with(['father', 'mother'])->findOrFail($id);

        $buildTree = function ($p, $currentDepth) use (&$buildTree, $depth) {
            if (!$p || $currentDepth > $depth) return null;
            return [
                'id' => $p->id,
                'name' => "{$p->first_name} {$p->last_name}",
                'gender' => $p->gender,
                'date_of_birth' => $p->date_of_birth?->format('Y-m-d'),
                'father' => $p->father ? $buildTree($p->father, $currentDepth + 1) : null,
                'mother' => $p->mother ? $buildTree($p->mother, $currentDepth + 1) : null,
            ];
        };

        return [
            'person' => $buildTree($person, 1),
            'children' => $this->getChildren($id)->map(fn($c) => [
                'id' => $c->id,
                'name' => "{$c->first_name} {$c->last_name}",
                'gender' => $c->gender,
                'date_of_birth' => $c->date_of_birth?->format('Y-m-d'),
            ]),
            'spouses' => $this->getSpouses($id),
        ];
    }
}
