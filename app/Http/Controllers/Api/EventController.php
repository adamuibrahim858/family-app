<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Event\StoreEventRequest;
use App\Http\Requests\Event\UpdateEventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::paginate(15);
        return EventResource::collection($events);
    }

    public function store(StoreEventRequest $request)
    {
        $data = $request->validated();
        if (auth()->check()) {
            $data['created_by'] = auth()->id();
        }
        $event = Event::create($data);
        return new EventResource($event);
    }

    public function show($id)
    {
        return new EventResource(Event::findOrFail($id));
    }

    public function update(UpdateEventRequest $request, $id)
    {
        $event = Event::findOrFail($id);
        $event->update($request->validated());
        return new EventResource($event);
    }

    public function destroy($id): JsonResponse
    {
        Event::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
