<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FamilyHistoryResource;
use App\Models\FamilyHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FamilyHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = FamilyHistory::with('person');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->input('status') !== 'all') {
                $query->where('status', $request->input('status'));
            }
        } else {
            $query->where('status', 'published');
        }

        if ($request->filled('person_id')) {
            $query->where('person_id', $request->integer('person_id'));
        }

        $perPage = max(1, min(100, $request->integer('per_page', 15)));
        $histories = $query->orderBy('period_start', 'asc')->paginate($perPage);

        return FamilyHistoryResource::collection($histories);
    }

    public function show($id)
    {
        return new FamilyHistoryResource(
            FamilyHistory::with('person')->findOrFail($id)
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'person_id' => 'nullable|exists:persons,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|string',
            'period_start' => 'nullable|date',
            'period_end' => 'nullable|date|after_or_equal:period_start',
            'status' => 'nullable|in:draft,published,archived',
        ]);

        if (auth()->check()) {
            $validated['created_by'] = auth()->id();
        }
        $validated['status'] = $validated['status'] ?? 'published';

        $history = FamilyHistory::create($validated);

        return (new FamilyHistoryResource($history->load('person')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, $id): FamilyHistoryResource
    {
        $history = FamilyHistory::findOrFail($id);
        $validated = $request->validate([
            'person_id' => 'nullable|exists:persons,id',
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'image' => 'nullable|string',
            'period_start' => 'nullable|date',
            'period_end' => 'nullable|date',
            'status' => 'sometimes|required|in:draft,published,archived',
        ]);

        $history->update($validated);
        return new FamilyHistoryResource($history->load('person'));
    }

    public function destroy($id): JsonResponse
    {
        FamilyHistory::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
