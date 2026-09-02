<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Gallery\StoreGalleryRequest;
use App\Http\Requests\Gallery\UpdateGalleryRequest;
use App\Http\Resources\GalleryResource;
use App\Models\Gallery;
use Illuminate\Http\JsonResponse;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('person')->paginate(15);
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
        return new GalleryResource(Gallery::with('person')->findOrFail($id));
    }

    public function update(UpdateGalleryRequest $request, $id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->update($request->validated());
        return new GalleryResource($gallery);
    }

    public function destroy($id): JsonResponse
    {
        Gallery::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
