<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Event\StoreEventRequest;
use App\Http\Requests\Event\UpdateEventRequest;
use App\Http\Resources\EventAttendeeResource;
use App\Http\Resources\EventParticipantResource;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Models\EventAttendee;
use App\Models\EventParticipant;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EventController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Event::with(['creator', 'participants.person', 'attendees.user']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $allowedSortFields = ['id', 'title', 'type', 'starts_at', 'ends_at', 'status', 'created_at'];
        $sortField = $request->input('sort_field', 'starts_at');
        if (!in_array($sortField, $allowedSortFields, true)) {
            $sortField = 'starts_at';
        }
        $sortDirection = strtolower((string) $request->input('sort_direction', 'asc')) === 'desc' ? 'desc' : 'asc';
        $perPage = max(1, min(100, $request->integer('per_page', 15)));

        $events = $query->orderBy($sortField, $sortDirection)->paginate($perPage);

        return EventResource::collection($events);
    }

    public function store(StoreEventRequest $request, NotificationService $notificationService): JsonResponse
    {
        $data = $request->validated();
        if (auth()->check()) {
            $data['created_by'] = auth()->id();
        }

        $event = Event::create($data);

        // Auto-broadcast system notification to all users
        $startsFormatted = $event->starts_at ? $event->starts_at->format('M d, Y @ h:i A') : 'TBD';
        $location = $event->location ?: 'Location TBD';
        $notificationService->broadcastToAll(
            "New Family Event: {$event->title}",
            "A new family event has been scheduled for {$startsFormatted} at {$location}.",
            ['type' => 'event', 'event_id' => $event->id]
        );

        $event->load(['creator', 'participants.person', 'attendees.user']);

        return (new EventResource($event))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): EventResource
    {
        $event = Event::with(['creator', 'participants.person', 'attendees.user'])->findOrFail($id);
        return new EventResource($event);
    }

    public function update(UpdateEventRequest $request, int $id): EventResource
    {
        $event = Event::findOrFail($id);
        $event->update($request->validated());
        $event->load(['creator', 'participants.person', 'attendees.user']);

        return new EventResource($event);
    }

    public function destroy(int $id): JsonResponse
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return response()->json(['message' => 'Event deleted successfully.'], 200);
    }

    public function rsvp(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|string|in:attending,maybe,declined',
        ]);

        $event = Event::findOrFail($id);

        $attendee = EventAttendee::updateOrCreate(
            [
                'event_id' => $event->id,
                'user_id' => auth()->id(),
            ],
            [
                'status' => $request->input('status'),
            ]
        );

        $attendee->load('user');

        return response()->json([
            'message' => 'RSVP status updated successfully',
            'data' => new EventAttendeeResource($attendee),
        ]);
    }

    public function attendees(int $id): AnonymousResourceCollection
    {
        $event = Event::findOrFail($id);
        $attendees = EventAttendee::with('user')->where('event_id', $event->id)->get();

        return EventAttendeeResource::collection($attendees);
    }

    public function participants(int $id): AnonymousResourceCollection
    {
        $event = Event::findOrFail($id);
        $participants = EventParticipant::with('person')->where('event_id', $event->id)->get();

        return EventParticipantResource::collection($participants);
    }

    public function addParticipant(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'person_id' => 'required|integer|exists:persons,id',
            'role' => 'nullable|string|max:255',
        ]);

        $event = Event::findOrFail($id);

        $participant = EventParticipant::updateOrCreate(
            [
                'event_id' => $event->id,
                'person_id' => $request->input('person_id'),
            ],
            [
                'role' => $request->input('role'),
            ]
        );

        $participant->load('person');

        return (new EventParticipantResource($participant))
            ->response()
            ->setStatusCode(201);
    }

    public function removeParticipant(int $id, int $personId): JsonResponse
    {
        $event = Event::findOrFail($id);

        EventParticipant::where('event_id', $event->id)
            ->where('person_id', $personId)
            ->delete();

        return response()->json(['message' => 'Participant removed successfully.'], 200);
    }
}
