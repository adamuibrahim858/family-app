<?php

namespace Tests\Feature;

use App\Livewire\Persons\Show;
use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PersonParentAssignmentTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected Person $person;
    protected Person $father;
    protected Person $mother;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create(['role' => 'super_admin']);

        $this->person = Person::create([
            'first_name' => 'Funke', 'last_name' => 'Sanusi',
            'gender' => 'female', 'marital_status' => 'single',
            'status' => 'alive', 'father_id' => null, 'mother_id' => null,
        ]);

        $this->father = Person::create([
            'first_name' => 'Adewale', 'last_name' => 'Adeyemi',
            'gender' => 'male', 'marital_status' => 'married', 'status' => 'alive',
        ]);

        $this->mother = Person::create([
            'first_name' => 'Nkechi', 'last_name' => 'Okonkwo',
            'gender' => 'female', 'marital_status' => 'married', 'status' => 'alive',
        ]);
    }

    public function test_person_show_page_is_accessible_by_authenticated_user(): void
    {
        $this->actingAs($this->adminUser);
        $response = $this->get(route('admin.family.persons.show', $this->person));
        $response->assertOk();
    }

    public function test_person_show_page_shows_no_parent_assigned_state(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->assertSee('No father assigned.')
            ->assertSee('No mother assigned.')
            ->assertSee('Assign Father')
            ->assertSee('Assign Mother');
    }

    public function test_opening_assign_father_modal_sets_correct_state(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'father')
            ->assertSet('showParentModal', true)
            ->assertSet('parentType', 'father')
            ->assertSet('selectedParentId', null);
    }

    public function test_opening_assign_mother_modal_sets_correct_state(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'mother')
            ->assertSet('showParentModal', true)
            ->assertSet('parentType', 'mother')
            ->assertSet('selectedParentId', null);
    }

    public function test_selecting_a_parent_sets_selectedParentId(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'father')
            ->call('selectParent', $this->father->id)
            ->assertSet('selectedParentId', $this->father->id);
    }

    public function test_saving_father_assigns_father_id_and_dispatches_success_notification(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'father')
            ->call('selectParent', $this->father->id)
            ->call('saveParent')
            ->assertSet('showParentModal', false)
            ->assertDispatched('notify');

        $this->assertDatabaseHas('persons', [
            'id' => $this->person->id,
            'father_id' => $this->father->id,
        ]);
    }

    public function test_saving_mother_assigns_mother_id_and_dispatches_success_notification(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'mother')
            ->call('selectParent', $this->mother->id)
            ->call('saveParent')
            ->assertSet('showParentModal', false)
            ->assertDispatched('notify');

        $this->assertDatabaseHas('persons', [
            'id' => $this->person->id,
            'mother_id' => $this->mother->id,
        ]);
    }

    public function test_person_cannot_be_assigned_as_their_own_father(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'father')
            ->call('selectParent', $this->person->id)
            ->call('saveParent')
            ->assertHasErrors(['selectedParentId']);

        $this->assertDatabaseHas('persons', [
            'id' => $this->person->id,
            'father_id' => null,
        ]);
    }

    public function test_biological_child_cannot_be_assigned_as_parent(): void
    {
        $child = Person::create([
            'first_name' => 'Chidi', 'last_name' => 'Sanusi',
            'gender' => 'male', 'marital_status' => 'single',
            'status' => 'alive', 'mother_id' => $this->person->id,
        ]);

        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'father')
            ->call('selectParent', $child->id)
            ->call('saveParent')
            ->assertHasErrors(['selectedParentId']);
    }

    public function test_female_cannot_be_assigned_as_father(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'father')
            ->call('selectParent', $this->mother->id)
            ->call('saveParent')
            ->assertHasErrors(['selectedParentId']);
    }

    public function test_male_cannot_be_assigned_as_mother(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'mother')
            ->call('selectParent', $this->father->id)
            ->call('saveParent')
            ->assertHasErrors(['selectedParentId']);
    }

    public function test_saving_without_selecting_any_person_shows_validation_error(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'father')
            ->call('saveParent')
            ->assertHasErrors(['selectedParentId']);
    }

    public function test_updating_existing_father_replaces_old_father(): void
    {
        $this->person->update(['father_id' => $this->father->id]);
        $this->person->refresh();

        $newFather = Person::create([
            'first_name' => 'Bello', 'last_name' => 'Musa',
            'gender' => 'male', 'marital_status' => 'married', 'status' => 'alive',
        ]);

        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'father')
            ->assertSet('selectedParentId', $this->father->id)
            ->call('selectParent', $newFather->id)
            ->call('saveParent')
            ->assertSet('showParentModal', false)
            ->assertDispatched('notify');

        $this->assertDatabaseHas('persons', [
            'id' => $this->person->id,
            'father_id' => $newFather->id,
        ]);
    }

    public function test_updating_existing_mother_replaces_old_mother(): void
    {
        $this->person->update(['mother_id' => $this->mother->id]);
        $this->person->refresh();

        $newMother = Person::create([
            'first_name' => 'Amina', 'last_name' => 'Ibrahim',
            'gender' => 'female', 'marital_status' => 'married', 'status' => 'alive',
        ]);

        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'mother')
            ->assertSet('selectedParentId', $this->mother->id)
            ->call('selectParent', $newMother->id)
            ->call('saveParent')
            ->assertSet('showParentModal', false);

        $this->assertDatabaseHas('persons', [
            'id' => $this->person->id,
            'mother_id' => $newMother->id,
        ]);
    }

    public function test_removing_father_unassigns_father_id(): void
    {
        $this->person->update(['father_id' => $this->father->id]);
        $this->person->refresh();

        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('removeParent', 'father')
            ->assertDispatched('notify');

        $this->assertDatabaseHas('persons', [
            'id' => $this->person->id,
            'father_id' => null,
        ]);
    }

    public function test_closing_modal_resets_all_state(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->call('openAssignModal', 'father')
            ->call('selectParent', $this->father->id)
            ->call('closeParentModal')
            ->assertSet('showParentModal', false)
            ->assertSet('parentType', null)
            ->assertSet('selectedParentId', null)
            ->assertSet('parentSearch', '');
    }

    public function test_page_shows_update_button_when_father_exists(): void
    {
        $this->person->update(['father_id' => $this->father->id]);
        $this->person->refresh();

        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->assertSee('Update')
            ->assertDontSee('Assign Father');
    }

    public function test_parent_with_passport_image_is_visible_in_view(): void
    {
        $this->father->update(['passport' => 'https://randomuser.me/api/portraits/men/1.jpg']);
        $this->person->update(['father_id' => $this->father->id]);
        $this->person->refresh();

        Livewire::actingAs($this->adminUser)
            ->test(Show::class, ['person' => $this->person])
            ->assertSee('https://randomuser.me/api/portraits/men/1.jpg')
            ->assertSee($this->father->full_name);
    }
}
