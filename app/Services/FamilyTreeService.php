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

    /**
     * Finds the relationship and shortest path between two Person IDs.
     */
    public function findRelationship(int $personAId, int $personBId): array
    {
        $persons = Person::all()->keyBy('id');
        $personA = $persons->get($personAId);
        $personB = $persons->get($personBId);

        if (!$personA || !$personB) {
            return [
                'connected' => false,
                'summary' => 'One or both selected members could not be found.',
                'path' => [],
            ];
        }

        if ($personAId === $personBId) {
            return [
                'connected' => true,
                'same_person' => true,
                'a_to_b' => 'Self',
                'b_to_a' => 'Self',
                'summary' => "{$personA->full_name} and {$personB->full_name} are the same person.",
                'path' => [],
            ];
        }

        // Build adjacency list from biological parents + marriages
        $adj = [];
        $addEdge = function (int $from, int $to, string $label, bool $isMarriage = false) use (&$adj) {
            $adj[$from][] = [
                'to' => $to,
                'label' => $label,
                'is_marriage' => $isMarriage,
            ];
        };

        foreach ($persons as $p) {
            if ($p->father_id && $persons->has($p->father_id)) {
                $addEdge($p->id, $p->father_id, 'Father');
                $childLabel = $p->gender === 'male' ? 'Son' : ($p->gender === 'female' ? 'Daughter' : 'Child');
                $addEdge($p->father_id, $p->id, $childLabel);
            }
            if ($p->mother_id && $persons->has($p->mother_id)) {
                $addEdge($p->id, $p->mother_id, 'Mother');
                $childLabel = $p->gender === 'male' ? 'Son' : ($p->gender === 'female' ? 'Daughter' : 'Child');
                $addEdge($p->mother_id, $p->id, $childLabel);
            }
            if ($p->father_id && $p->mother_id && $persons->has($p->father_id) && $persons->has($p->mother_id)) {
                $addEdge($p->father_id, $p->mother_id, 'Spouse', true);
                $addEdge($p->mother_id, $p->father_id, 'Spouse', true);
            }
        }

        foreach (\App\Models\Marriage::with(['husband', 'wife'])->get() as $marriage) {
            $hPersonId = $marriage->husband?->person_id;
            $wPersonId = $marriage->wife?->person_id;
            if ($hPersonId && $wPersonId && $persons->has($hPersonId) && $persons->has($wPersonId)) {
                $addEdge($hPersonId, $wPersonId, 'Spouse', true);
                $addEdge($wPersonId, $hPersonId, 'Spouse', true);
            }
        }

        // BFS shortest path
        $visited = [$personAId => true];
        $prev = [];
        $queue = [$personAId];

        while (!empty($queue)) {
            $curr = array_shift($queue);
            if ($curr === $personBId) {
                break;
            }
            foreach ($adj[$curr] ?? [] as $edge) {
                $next = $edge['to'];
                if (!isset($visited[$next])) {
                    $visited[$next] = true;
                    $prev[$next] = ['from' => $curr, 'label' => $edge['label'], 'is_marriage' => $edge['is_marriage']];
                    $queue[] = $next;
                }
            }
        }

        if (!isset($prev[$personBId])) {
            return [
                'connected' => false,
                'summary' => "No recorded link found between {$personA->full_name} and {$personB->full_name}.",
                'path' => [],
            ];
        }

        $steps = [];
        $cursor = $personBId;
        while (isset($prev[$cursor])) {
            $info = $prev[$cursor];
            $fromP = $persons->get($info['from']);
            $toP = $persons->get($cursor);
            $steps[] = [
                'from_id' => $fromP->id,
                'from_name' => $fromP->full_name,
                'to_id' => $toP->id,
                'to_name' => $toP->full_name,
                'edge' => $info['label'],
                'is_marriage' => $info['is_marriage'],
            ];
            $cursor = $info['from'];
        }
        $steps = array_reverse($steps);

        return [
            'connected' => true,
            'hops' => count($steps),
            'summary' => "{$personA->full_name} and {$personB->full_name} are connected in " . count($steps) . ' step(s).',
            'path' => $steps,
        ];
    }
}
