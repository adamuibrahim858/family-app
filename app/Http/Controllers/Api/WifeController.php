<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\WifeResource;
use App\Models\Wife;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class WifeController extends Controller
{
    public function index()
    {
        return WifeResource::collection(Wife::with(['person', 'marriages.husband.person'])->paginate(15));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'person_id' => 'required|exists:persons,id|unique:wives,person_id',
            'status' => 'required|in:active,inactive',
        ]);
        $wife = Wife::create($validated);
        return new WifeResource($wife->load('person'));
    }

    public function show($id)
    {
        return new WifeResource(Wife::with(['person', 'marriages.husband.person'])->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $wife = Wife::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);
        $wife->update($validated);
        return new WifeResource($wife);
    }

    public function destroy($id): JsonResponse
    {
        Wife::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
