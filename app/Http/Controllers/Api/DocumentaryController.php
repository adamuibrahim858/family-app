<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Documentary\StoreDocumentaryRequest;
use App\Http\Requests\Documentary\UpdateDocumentaryRequest;
use App\Http\Resources\DocumentaryResource;
use App\Models\Documentary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentaryController extends Controller
{
    public function index(Request $request)
    {
        $query = Documentary::with('person');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('person_id')) {
            $query->where('person_id', $request->integer('person_id'));
        }

        $perPage = max(1, min(100, $request->integer('per_page', 15)));
        $documentaries = $query->orderBy('id', 'desc')->paginate($perPage);

        return DocumentaryResource::collection($documentaries);
    }

    public function store(StoreDocumentaryRequest $request)
    {
        $data = $request->validated();
        if (auth()->check()) {
            $data['created_by'] = auth()->id();
        }
        $doc = Documentary::create($data);
        return new DocumentaryResource($doc->load('person'));
    }

    public function show($id)
    {
        return new DocumentaryResource(Documentary::with('person')->findOrFail($id));
    }

    public function update(UpdateDocumentaryRequest $request, $id)
    {
        $doc = Documentary::findOrFail($id);
        $user = $request->user();
        if ($user && !$user->isAdmin() && $doc->created_by !== $user->id) {
            abort(403, 'You can only update documentaries you created.');
        }

        $doc->update($request->validated());
        return new DocumentaryResource($doc->load('person'));
    }

    public function destroy(Request $request, $id): JsonResponse
    {
        $doc = Documentary::findOrFail($id);
        $user = $request->user();
        if ($user && !$user->isAdmin() && $doc->created_by !== $user->id) {
            abort(403, 'You can only delete documentaries you created.');
        }

        $doc->delete();
        return response()->json(null, 204);
    }
}
