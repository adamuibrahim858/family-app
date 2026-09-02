<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Child\StoreChildRequest;
use App\Http\Requests\Child\UpdateChildRequest;
use App\Http\Resources\ChildResource;
use App\Models\Child;
use Illuminate\Http\JsonResponse;

class ChildController extends Controller
{
    public function index()
    {
        $children = Child::with(['marriage.husband.person', 'marriage.wife.person', 'person'])->paginate(15);
        return ChildResource::collection($children);
    }

    public function store(StoreChildRequest $request)
    {
        $child = Child::create($request->validated());
        return new ChildResource($child->load('person'));
    }

    public function show($id)
    {
        return new ChildResource(Child::with(['marriage.husband.person', 'marriage.wife.person', 'person'])->findOrFail($id));
    }

    public function update(UpdateChildRequest $request, $id)
    {
        $child = Child::findOrFail($id);
        $child->update($request->validated());
        return new ChildResource($child);
    }

    public function destroy($id): JsonResponse
    {
        Child::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
