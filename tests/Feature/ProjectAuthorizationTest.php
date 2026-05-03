<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_user_only_sees_their_own_projects(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Project::factory()->for($user)->create([
            'name' => 'Project Milik User A',
        ]);

        Project::factory()->for($otherUser)->create([
            'name' => 'Project Milik User B',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('projects.index'));

        $response->assertOk();
        $response->assertSee('Project Milik User A');
        $response->assertDontSee('Project Milik User B');
    }

    public function test_user_can_create_project_and_becomes_owner(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('projects.store'), [
                'name' => 'New Owned Project',
                'description' => 'Project ini harus punya owner.',
                'status' => 'active',
            ]);

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'user_id' => $user->id,
            'name' => 'New Owned Project',
        ]);
    }

    public function test_user_cannot_view_other_users_project(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $project = Project::factory()->for($otherUser)->create();

        $response = $this
            ->actingAs($user)
            ->get(route('projects.show', $project));

        $response->assertForbidden();
    }

    public function test_user_cannot_edit_other_users_project(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $project = Project::factory()->for($otherUser)->create();

        $response = $this
            ->actingAs($user)
            ->get(route('projects.edit', $project));

        $response->assertForbidden();
    }

    public function test_user_cannot_update_other_users_project(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $project = Project::factory()->for($otherUser)->create([
            'name' => 'Original Name',
        ]);

        $response = $this
            ->actingAs($user)
            ->put(route('projects.update', $project), [
                'name' => 'Hacked Name',
                'description' => 'Tidak boleh berubah.',
                'status' => 'completed',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'name' => 'Original Name',
        ]);

        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
            'name' => 'Hacked Name',
        ]);
    }

    public function test_user_cannot_delete_other_users_project(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $project = Project::factory()->for($otherUser)->create();

        $response = $this
            ->actingAs($user)
            ->delete(route('projects.destroy', $project));

        $response->assertForbidden();

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
        ]);
    }
}
