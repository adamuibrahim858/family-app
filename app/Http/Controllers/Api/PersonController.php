<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Person\StorePersonRequest;
use App\Http\Requests\Person\UpdatePersonRequest;
use App\Http\Resources\PersonResource;
use App\Services\PersonService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;

class PersonController extends Controller
{
    public function __construct(protected PersonService $personService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $persons = $this->personService->getAll($request->all());
        return PersonResource::collection($persons);
    }

    public function store(StorePersonRequest $request): PersonResource
    {
        $person = $this->personService->create($request->validated());
        return new PersonResource($person);
    }

    public function show(int $id): PersonResource
    {
        $person = $this->personService->findById($id);
        return new PersonResource($person);
    }

    public function update(UpdatePersonRequest $request, int $id): PersonResource
    {
        $person = $this->personService->update($id, $request->validated());
        return new PersonResource($person);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->personService->delete($id);
        return response()->json(null, 204);
    }

    public function parents(int $id): JsonResponse
    {
        $parents = $this->personService->getParents($id);
        return response()->json([
            'father' => $parents['father'] ? new PersonResource($parents['father']) : null,
            'mother' => $parents['mother'] ? new PersonResource($parents['mother']) : null,
        ]);
    }

    public function children(int $id): AnonymousResourceCollection
    {
        $children = $this->personService->getChildren($id);
        return PersonResource::collection($children);
    }

    public function spouses(int $id): JsonResponse
    {
        $spouses = $this->personService->getSpouses($id);
        return response()->json(['data' => $spouses]);
    }

    public function tree(int $id): JsonResponse
    {
        $tree = $this->personService->getFamilyTree($id);
        return response()->json(['data' => $tree]);
    }
}
