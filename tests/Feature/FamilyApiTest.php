<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Person;
use App\Models\Husband;
use App\Models\Wife;
use App\Models\Marriage;
use App\Models\Child;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_registration_and_login()
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Admin User',
            'email' => 'admin@family.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['data', 'access_token', 'token_type']);

        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'admin@family.com',
            'password' => 'Password123!',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['access_token']);
    }

    public function test_person_crud_and_family_relations()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        // Create Father
        $fatherRes = $this->postJson('/api/persons', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'gender' => 'male',
            'marital_status' => 'married',
            'status' => 'alive',
        ]);
        $fatherRes->assertStatus(201);
        $fatherId = $fatherRes->json('data.id');

        // Create Mother
        $motherRes = $this->postJson('/api/persons', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'gender' => 'female',
            'marital_status' => 'married',
            'status' => 'alive',
        ]);
        $motherRes->assertStatus(201);
        $motherId = $motherRes->json('data.id');

        // Create Child Person
        $childRes = $this->postJson('/api/persons', [
            'first_name' => 'Junior',
            'last_name' => 'Doe',
            'gender' => 'male',
            'father_id' => $fatherId,
            'mother_id' => $motherId,
            'marital_status' => 'single',
            'status' => 'alive',
        ]);
        $childRes->assertStatus(201);
        $childPersonId = $childRes->json('data.id');

        // Verify Parents Endpoint
        $parentsRes = $this->getJson("/api/persons/{$childPersonId}/parents");
        $parentsRes->assertStatus(200)
            ->assertJsonPath('father.id', $fatherId)
            ->assertJsonPath('mother.id', $motherId);

        // Verify Children Endpoint for Father
        $childrenRes = $this->getJson("/api/persons/{$fatherId}/children");
        $childrenRes->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $childPersonId);

        // Create Husband & Wife
        $husband = Husband::create(['person_id' => $fatherId, 'status' => 'active']);
        $wife = Wife::create(['person_id' => $motherId, 'status' => 'active']);

        // Create Marriage
        $marriageRes = $this->postJson('/api/marriages', [
            'husband_id' => $husband->id,
            'wife_id' => $wife->id,
            'marriage_type' => 'court',
            'status' => 'in_marriage',
        ]);
        $marriageRes->assertStatus(201);
        $marriageId = $marriageRes->json('data.id');

        // Link Child to Marriage
        $childRecordRes = $this->postJson('/api/children', [
            'marriage_id' => $marriageId,
            'person_id' => $childPersonId,
            'wedlock' => true,
            'birth_order' => 1,
            'status' => 'alive',
        ]);
        $childRecordRes->assertStatus(201);

        // Verify Spouses Endpoint
        $spousesRes = $this->getJson("/api/persons/{$fatherId}/spouses");
        $spousesRes->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // Verify Family Tree Endpoint
        $treeRes = $this->getJson("/api/persons/{$childPersonId}/tree");
        $treeRes->assertStatus(200)
            ->assertJsonPath('data.person.id', $childPersonId)
            ->assertJsonPath('data.person.father.id', $fatherId);

        // Dashboard Statistics
        $statsRes = $this->getJson('/api/dashboard/statistics');
        $statsRes->assertStatus(200)
            ->assertJsonPath('data.total_persons', 3)
            ->assertJsonPath('data.total_marriages', 1)
            ->assertJsonPath('data.total_children', 1);
    }
}
