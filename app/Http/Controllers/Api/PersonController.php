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
        $data = $request->validated();
        if (auth()->check() && empty($data['created_by'])) {
            $data['created_by'] = auth()->id();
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
        $person = $this->personRepository->update($id, $request->validated());
        return new PersonResource($person);
    }

    public function destroy(int $id): JsonResponse
    {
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
}

