<?php

namespace Tests\Feature;

use App\Models\Documentary;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Media;
use App\Models\Person;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_requests_cannot_read_family_pii(): void
    {
        $this->getJson('/api/persons')->assertStatus(401);
        $this->getJson('/api/events')->assertStatus(401);
        $this->getJson('/api/galleries')->assertStatus(401);
        $this->getJson('/api/notifications')->assertStatus(401);
        $this->getJson('/api/dashboard/statistics')->assertStatus(401);
    }

    public function test_suspended_user_cannot_login_or_access_protected_routes(): void
    {
        $user = User::factory()->create([
            'email' => 'suspended@family.com',
            'password' => bcrypt('Password123!'),
            'status' => 'suspended',
            'role' => 'editor',
        ]);

        $this->postJson('/api/auth/login', [
            'email' => 'suspended@family.com',
            'password' => 'Password123!',
        ])->assertStatus(403);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/persons')
            ->assertStatus(403);
    }

    public function test_newly_registered_user_is_not_linked_to_unrelated_person_by_id(): void
    {
        $stranger = Person::create([
            'first_name' => 'Patriarch',
            'last_name' => 'Salman',
            'gender' => 'male',
            'email' => 'patriarch@family.com',
            'marital_status' => 'married',
            'status' => 'alive',
        ]);

        // Ensure first registered user gets id matching $stranger->id (1)
        $response = $this->postJson('/api/auth/register', [
            'name' => 'New Member',
            'email' => 'new.member@family.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(201);
        $this->assertNull($response->json('person'));
        $this->assertNotEquals($stranger->email, $response->json('data.email'));
    }

    public function test_editor_cannot_delete_or_modify_other_members_or_access_admin_portal(): void
    {
        $editor = User::factory()->create([
            'email' => 'editor@family.com',
            'role' => 'editor',
            'status' => 'active',
        ]);

        $otherPerson = Person::create([
            'first_name' => 'Elder',
            'last_name' => 'Salman',
            'gender' => 'male',
            'email' => 'elder@family.com',
            'marital_status' => 'married',
            'status' => 'alive',
        ]);

        $ownPerson = Person::create([
            'first_name' => 'Editor',
            'last_name' => 'Member',
            'gender' => 'female',
            'email' => 'editor@family.com',
            'marital_status' => 'single',
            'status' => 'alive',
            'created_by' => $editor->id,
        ]);

        // Editor cannot update another person
        $this->actingAs($editor, 'sanctum')
            ->putJson("/api/persons/{$otherPerson->id}", [
                'first_name' => 'Hacked',
            ])
            ->assertStatus(403);

        // Editor CAN update their own profile
        $this->actingAs($editor, 'sanctum')
            ->putJson("/api/persons/{$ownPerson->id}", [
                'occupation' => 'Architect',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.occupation', 'Architect');

        // Editor cannot delete persons or create admin-managed events
        $this->actingAs($editor, 'sanctum')
            ->deleteJson("/api/persons/{$otherPerson->id}")
            ->assertStatus(403);

        $this->actingAs($editor, 'sanctum')
            ->postJson('/api/events', [
                'title' => 'Unauthorized Event',
                'type' => 'reunion',
                'starts_at' => now()->addDays(2)->toDateTimeString(),
                'status' => 'scheduled',
            ])
            ->assertStatus(403);

        // Editor cannot delete someone else's documentary
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $adminDoc = Documentary::create([
            'person_id' => $otherPerson->id,
            'title' => 'Admin Doc',
            'content' => 'Official family chronicle',
            'status' => 'published',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($editor, 'sanctum')
            ->deleteJson("/api/documentaries/{$adminDoc->id}")
            ->assertStatus(403);

        // Editor cannot access web admin portal
        $this->actingAs($editor)
            ->get('/admin/admin/users')
            ->assertStatus(403);
    }

    public function test_gallery_eager_loads_media_and_returns_absolute_urls(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $person = Person::create([
            'first_name' => 'Amina',
            'last_name' => 'Salman',
            'gender' => 'female',
            'passport' => 'passports/amina.jpg',
            'marital_status' => 'married',
            'status' => 'alive',
        ]);

        $gallery = Gallery::create([
            'person_id' => $person->id,
            'title' => 'Heritage Album',
            'description' => 'Archival photos',
            'photos' => ['galleries/photo1.jpg'],
            'cover_photo' => '/storage/galleries/cover.jpg',
            'created_by' => $user->id,
        ]);

        Media::create([
            'gallery_id' => $gallery->id,
            'file_path' => 'galleries/photo2.jpg',
            'file_type' => 'image',
        ]);

        $res = $this->actingAs($user, 'sanctum')->getJson('/api/galleries');
        $res->assertStatus(200);

        $photos = $res->json('data.0.photos');
        $this->assertCount(2, $photos);
        $this->assertStringStartsWith('http', $photos[0]);
        $this->assertStringStartsWith('http', $photos[1]);
        $this->assertStringStartsWith('http', $res->json('data.0.cover_photo'));
        $this->assertStringStartsWith('http', $res->json('data.0.person.passport'));
    }

    public function test_broadcast_notifications_can_be_marked_as_read(): void
    {
        $user = User::factory()->create(['role' => 'editor', 'status' => 'active']);
        $broadcast = SystemNotification::create([
            'user_id' => null,
            'title' => 'Global Announcement',
            'body' => 'Family reunion next month.',
            'status' => 'unread',
        ]);

        $this->actingAs($user, 'sanctum')
            ->postJson("/api/notifications/{$broadcast->id}/read")
            ->assertStatus(200);
    }

    public function test_relationship_endpoint_returns_connection_path(): void
    {
        $user = User::factory()->create(['role' => 'editor', 'status' => 'active']);
        $father = Person::create([
            'first_name' => 'Salman',
            'last_name' => 'Adeyemi',
            'gender' => 'male',
            'marital_status' => 'married',
            'status' => 'alive',
        ]);
        $son = Person::create([
            'first_name' => 'Ibrahim',
            'last_name' => 'Salman',
            'gender' => 'male',
            'father_id' => $father->id,
            'marital_status' => 'married',
            'status' => 'alive',
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson("/api/persons/relationship?person_a={$father->id}&person_b={$son->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.connected', true)
            ->assertJsonPath('data.hops', 1);
    }

    public function test_security_headers_are_attached_to_responses(): void
    {
        $response = $this->get('/up');
        $response->assertStatus(200)
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_change_password_and_create_admin_command(): void
    {
        $user = User::factory()->create([
            'email' => 'member@family.com',
            'password' => bcrypt('OldPassword123!'),
            'role' => 'editor',
            'status' => 'active',
        ]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/auth/change-password', [
                'current_password' => 'WrongPassword!',
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ])
            ->assertStatus(422);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/auth/change-password', [
                'current_password' => 'OldPassword123!',
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ])
            ->assertStatus(200);

        $this->artisan('app:create-admin', [
            '--name' => 'Prod Super Admin',
            '--email' => 'boss@salmanfamily.ng',
            '--password' => 'UltraStrongProdPass2026!',
            '--role' => 'super_admin',
        ])->assertSuccessful();

        $this->assertDatabaseHas('users', [
            'email' => 'boss@salmanfamily.ng',
            'role' => 'super_admin',
            'status' => 'active',
        ]);
    }
}
