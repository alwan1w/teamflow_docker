<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_project_owner_can_update_task_status(): void
    {
        $user = User::factory()->create();

        $project = Project::factory()->for($user)->create();

        $task = Task::create([
            'project_id' => $project->id,
            'title' => 'Design dashboard',
            'description' => 'Buat tampilan dashboard.',
            'status' => 'todo',
            'priority' => 'medium',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch(route('projects.tasks.update-status', [$project, $task]), [
                'status' => 'done',
            ]);

        $response->assertRedirect(route('projects.show', $project));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'done',
        ]);
    }

    public function test_user_cannot_update_task_status_on_other_users_project(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $project = Project::factory()->for($otherUser)->create();

        $task = Task::create([
            'project_id' => $project->id,
            'title' => 'Private task',
            'description' => 'Tidak boleh diubah user lain.',
            'status' => 'todo',
            'priority' => 'medium',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch(route('projects.tasks.update-status', [$project, $task]), [
                'status' => 'done',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'todo',
        ]);
    }
}
