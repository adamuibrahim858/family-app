<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HusbandResource;
use App\Models\Husband;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HusbandController extends Controller
{
    public function index()
    {
        return HusbandResource::collection(Husband::with(['person', 'marriages.wife.person'])->paginate(15));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'person_id' => 'required|exists:persons,id|unique:husbands,person_id',
            'status' => 'required|in:active,inactive',
        ]);
        $husband = Husband::create($validated);
        return new HusbandResource($husband->load('person'));
    }

    public function show($id)
    {
        return new HusbandResource(Husband::with(['person', 'marriages.wife.person'])->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $husband = Husband::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);
        $husband->update($validated);
        return new HusbandResource($husband);
    }

    public function destroy($id): JsonResponse
    {
        Husband::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
