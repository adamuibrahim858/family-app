<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Gallery\StoreGalleryRequest;
use App\Http\Requests\Gallery\UpdateGalleryRequest;
use App\Http\Resources\GalleryResource;
use App\Models\Gallery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with(['person', 'media']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('person_id')) {
            $query->where('person_id', $request->integer('person_id'));
        }

        $perPage = max(1, min(100, $request->integer('per_page', 15)));
        $galleries = $query->orderBy('id', 'desc')->paginate($perPage);

        return GalleryResource::collection($galleries);
    }

    public function store(StoreGalleryRequest $request)
    {
        $data = $request->validated();
        if (auth()->check()) {
            $data['created_by'] = auth()->id();
        }
        $gallery = Gallery::create($data);
        return new GalleryResource($gallery->load('person'));
    }

    public function show($id)
    {
        return new GalleryResource(Gallery::with(['person', 'media'])->findOrFail($id));
    }

    public function update(UpdateGalleryRequest $request, $id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->update($request->validated());
        return new GalleryResource($gallery->load('person'));
    }

    public function destroy($id): JsonResponse
    {
        Gallery::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
