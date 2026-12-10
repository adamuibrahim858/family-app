<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventAttendee;
use App\Models\EventParticipant;
use App\Models\Person;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_events_with_filters()
    {
        $user = User::factory()->create();

        Event::create([
            'title' => 'Adeyemi Annual Reunion',
            'type' => 'reunion',
            'starts_at' => now()->addDays(10),
            'status' => 'scheduled',
        ]);

        Event::create([
            'title' => 'Grandpa 80th Birthday',
            'type' => 'birth',
            'starts_at' => now()->subDays(10),
            'status' => 'completed',
        ]);

        // Unfiltered
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/events');
        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');

        // Filter by search
        $searchRes = $this->actingAs($user, 'sanctum')->getJson('/api/events?search=Reunion');
        $searchRes->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Adeyemi Annual Reunion');

        // Filter by type
        $typeRes = $this->actingAs($user, 'sanctum')->getJson('/api/events?type=birth');
        $typeRes->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Grandpa 80th Birthday');
    }

    public function test_authenticated_user_can_create_event_and_broadcasts_notification()
    {
        $user = User::factory()->create(['name' => 'John Organizer']);
        User::factory()->count(2)->create(); // other users to receive broadcast

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/events', [
            'title' => 'Family Summit 2026',
            'type' => 'reunion',
            'description' => 'Annual gathering of all lineage branches.',
            'starts_at' => '2026-12-25 10:00:00',
            'location' => 'Civic Center, Lagos',
            'status' => 'scheduled',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'Family Summit 2026')
            ->assertJsonPath('data.type', 'reunion')
            ->assertJsonPath('data.created_by', $user->id);

        $this->assertDatabaseHas('events', [
            'title' => 'Family Summit 2026',
            'created_by' => $user->id,
        ]);

        // Verify broadcast notifications were created for all users
        $this->assertDatabaseHas('system_notifications', [
            'title' => 'New Family Event: Family Summit 2026',
        ]);
    }

    public function test_user_can_rsvp_to_event()
    {
        $user = User::factory()->create();
        $event = Event::create([
            'title' => 'Heritage Gala',
            'type' => 'anniversary',
            'starts_at' => now()->addDays(5),
            'status' => 'scheduled',
        ]);

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/events/{$event->id}/rsvp", [
            'status' => 'attending',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'attending')
            ->assertJsonPath('data.user_id', $user->id);

        $this->assertDatabaseHas('event_attendees', [
            'event_id' => $event->id,
            'user_id' => $user->id,
            'status' => 'attending',
        ]);

        // Check event resource returns updated user_rsvp_status
        $eventRes = $this->actingAs($user, 'sanctum')->getJson("/api/events/{$event->id}");
        $eventRes->assertStatus(200)
            ->assertJsonPath('data.user_rsvp_status', 'attending')
            ->assertJsonPath('data.rsvp_summary.attending', 1);
    }

    public function test_can_manage_event_participants()
    {
        $user = User::factory()->create();
        $event = Event::create([
            'title' => 'Family History Seminar',
            'type' => 'other',
            'starts_at' => now()->addDays(15),
            'status' => 'scheduled',
        ]);

        $person = Person::create([
            'first_name' => 'Babatunde',
            'last_name' => 'Adeyemi',
            'gender' => 'male',
            'marital_status' => 'single',
            'status' => 'alive',
        ]);

        // Add participant
        $addRes = $this->actingAs($user, 'sanctum')->postJson("/api/events/{$event->id}/participants", [
            'person_id' => $person->id,
            'role' => 'Keynote Speaker',
        ]);

        $addRes->assertStatus(201)
            ->assertJsonPath('data.role', 'Keynote Speaker')
            ->assertJsonPath('data.person_id', $person->id);

        // Fetch participants
        $getRes = $this->actingAs($user, 'sanctum')->getJson("/api/events/{$event->id}/participants");
        $getRes->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.person.first_name', 'Babatunde');

        // Remove participant
        $delRes = $this->actingAs($user, 'sanctum')->deleteJson("/api/events/{$event->id}/participants/{$person->id}");
        $delRes->assertStatus(200);

        $this->assertDatabaseMissing('event_participants', [
            'event_id' => $event->id,
            'person_id' => $person->id,
        ]);
    }
}
