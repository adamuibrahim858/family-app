<?php

namespace App\Services;

use App\Models\Person;

class FamilyTreeService
{
    public function getTreeData(?int $rootPersonId = null, int $maxGenerations = 4): array
    {
        $rootPerson = $rootPersonId ? Person::with(['father', 'mother', 'husband.marriages.children', 'wife.marriages.children'])->find($rootPersonId) : Person::whereNull('father_id')->whereNull('mother_id')->first();

        if (!$rootPerson) {
            $rootPerson = Person::first();
        }

        if (!$rootPerson) {
            return ['nodes' => [], 'links' => []];
        }

        return $this->buildSubtree($rootPerson, $maxGenerations);
    }

    protected function buildSubtree(Person $person, int $depth): array
    {
        $node = [
            'id' => $person->id,
            'name' => $person->full_name,
            'first_name' => $person->first_name,
            'last_name' => $person->last_name,
            'title' => $person->title,
            'gender' => $person->gender,
            'status' => $person->status,
            'dob' => $person->date_of_birth ? $person->date_of_birth->format('Y-m-d') : null,
            'passport' => $person->passport,
            'occupation' => $person->occupation,
            'children' => [],
            'spouses' => [],
        ];

        if ($depth <= 0) {
            return $node;
        }

        // Get spouses & children
        if ($person->gender === 'male' && $person->husband) {
            $marriages = $person->husband->marriages()->with(['wife.person', 'children.person'])->get();
            foreach ($marriages as $marriage) {
                if ($marriage->wife && $marriage->wife->person) {
                    $node['spouses'][] = [
                        'id' => $marriage->wife->person->id,
                        'name' => $marriage->wife->person->full_name,
                        'marriage_date' => $marriage->marriage_date ? $marriage->marriage_date->format('Y-m-d') : null,
                    ];
                }

                foreach ($marriage->children as $child) {
                    if ($child->person) {
                        $node['children'][] = $this->buildSubtree($child->person, $depth - 1);
                    }
                }
            }
        } elseif ($person->gender === 'female' && $person->wife) {
            $marriages = $person->wife->marriages()->with(['husband.person', 'children.person'])->get();
            foreach ($marriages as $marriage) {
                if ($marriage->husband && $marriage->husband->person) {
                    $node['spouses'][] = [
                        'id' => $marriage->husband->person->id,
                        'name' => $marriage->husband->person->full_name,
                        'marriage_date' => $marriage->marriage_date ? $marriage->marriage_date->format('Y-m-d') : null,
                    ];
                }

                foreach ($marriage->children as $child) {
                    if ($child->person) {
                        $node['children'][] = $this->buildSubtree($child->person, $depth - 1);
                    }
                }
            }
        } else {
            // Direct biological children search
            $children = Person::where('father_id', $person->id)->orWhere('mother_id', $person->id)->get();
            foreach ($children as $child) {
                $node['children'][] = $this->buildSubtree($child, $depth - 1);
            }
        }

        return $node;
    }
}
