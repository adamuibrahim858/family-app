<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marriage\StoreMarriageRequest;
use App\Http\Requests\Marriage\UpdateMarriageRequest;
use App\Http\Resources\MarriageResource;
use App\Http\Resources\ChildResource;
use App\Models\Marriage;
use Illuminate\Http\JsonResponse;

class MarriageController extends Controller
{
    public function index()
    {
        $marriages = Marriage::with(['husband.person', 'wife.person', 'children.person'])->paginate(15);
        return MarriageResource::collection($marriages);
    }

    public function store(StoreMarriageRequest $request)
    {
        $data = $request->validated();
        if (auth()->check()) {
            $data['created_by'] = auth()->id();
        }
        $marriage = Marriage::create($data);
        return new MarriageResource($marriage->load(['husband.person', 'wife.person']));
    }

    public function show($id)
    {
        return new MarriageResource(Marriage::with(['husband.person', 'wife.person', 'children.person'])->findOrFail($id));
    }

    public function update(UpdateMarriageRequest $request, $id)
    {
        $marriage = Marriage::findOrFail($id);
        $marriage->update($request->validated());
        return new MarriageResource($marriage);
    }

    public function destroy($id): JsonResponse
    {
        Marriage::findOrFail($id)->delete();
        return response()->json(null, 204);
    }

    public function children($id)
    {
        $marriage = Marriage::with('children.person')->findOrFail($id);
        return ChildResource::collection($marriage->children);
    }
}
