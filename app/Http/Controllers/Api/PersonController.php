<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Person\StorePersonRequest;
use App\Http\Requests\Person\UpdatePersonRequest;
use App\Http\Resources\PersonResource;
use App\Repositories\PersonRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;

class PersonController extends Controller
{
    public function __construct(protected PersonRepository $personRepository) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $persons = $this->personRepository->getAllPaginated($request->all());
        return PersonResource::collection($persons);
    }

    public function store(StorePersonRequest $request): PersonResource
    {
        $user = $request->user();
        $data = $request->validated();

        if ($user && !$user->isAdmin() && !$user->hasPermission('persons.create')) {
            $incomingEmail = $data['email'] ?? null;
            if (!empty($incomingEmail) && strcasecmp($incomingEmail, $user->email) !== 0) {
                abort(403, 'You can only create a family profile using your own email address.');
            }
            if ($user->person !== null) {
                abort(403, 'Your account is already linked to an existing family profile.');
            }
            $data['created_by'] = $user->id;
        } elseif ($user && empty($data['created_by'])) {
            $data['created_by'] = $user->id;
        }

        $person = $this->personRepository->create($data);
        return new PersonResource($person);
    }

    public function show(int $id): PersonResource
    {
        $person = $this->personRepository->findById($id);
        return new PersonResource($person);
    }

    public function update(UpdatePersonRequest $request, int $id): PersonResource
    {
        $user = $request->user();
        $existing = $this->personRepository->findById($id);

        if ($user && !$user->isAdmin() && !$user->hasPermission('persons.update')) {
            $ownsByCreator = $existing->created_by !== null && $existing->created_by === $user->id;
            $ownsByEmail = !empty($existing->email) && strcasecmp($existing->email, $user->email) === 0;
            if (!$ownsByCreator && !$ownsByEmail) {
                abort(403, 'You do not have permission to update another family member.');
            }
        }

        $person = $this->personRepository->update($id, $request->validated());
        return new PersonResource($person);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isAdmin() && !$user->hasPermission('persons.delete')) {
            abort(403, 'Forbidden. Only administrators can delete family members.');
        }

        $this->personRepository->delete($id);
        return response()->json(null, 204);
    }

    public function parents(int $id): JsonResponse
    {
        $parents = $this->personRepository->getParents($id);
        return response()->json([
            'father' => $parents['father'] ? new PersonResource($parents['father']) : null,
            'mother' => $parents['mother'] ? new PersonResource($parents['mother']) : null,
        ]);
    }

    public function children(int $id): AnonymousResourceCollection
    {
        $children = $this->personRepository->getChildren($id);
        return PersonResource::collection($children);
    }

    public function spouses(int $id): JsonResponse
    {
        $spouses = $this->personRepository->getSpouses($id);
        return response()->json(['data' => $spouses]);
    }

    public function tree(int $id): JsonResponse
    {
        $tree = $this->personRepository->getFamilyTree($id);
        return response()->json(['data' => $tree]);
    }

    public function relationship(Request $request, \App\Services\FamilyTreeService $treeService): JsonResponse
    {
        $validated = $request->validate([
            'person_a' => 'required|integer|exists:persons,id',
            'person_b' => 'required|integer|exists:persons,id',
        ]);

        $result = $treeService->findRelationship(
            (int) $validated['person_a'],
            (int) $validated['person_b']
        );

        return response()->json(['data' => $result]);
    }
}

