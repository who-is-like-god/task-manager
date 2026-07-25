<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Project;
use App\Models\Task;

class TaskTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_user_can_view_tasks_page(): void
    {
        $response = $this->get(route('tasks.index'));
        $response->assertStatus(200);
    }

    public function test_user_can_create_a_task(): void
    {
        $project = Project::factory()->create();

        $response = $this->post(route('tasks.store'), [
            'project_id' => $project->id,
            'name' => 'Export',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'name' => 'Export',
            'priority' => 1,
        ]);
    }

    public function test_task_name_and_project_id_are_requird(): void
    {
        $response = $this->post(route('tasks.store'), [
            'name' => '',
            'project_id' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'project_id']);

        $this->assertDatabaseMissing('tasks', [
            'name' => '',
        ]);
    }

    public function test_user_can_update_a_task(): void
    {
        $project = Project::factory()->create();
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'name' => 'Old task name',
        ]);

        $response = $this->put(route('tasks.update', $project), [
            'project_id' => $project->id,
            'name' => 'Updated task Name',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'name' => 'Updated task Name',
        ]);
    }

    public function test_user_can_delete_a_task(): void
    {
        $project = Project::factory()->create();
        $task = Task::factory()->create([
           'project_id' => $project->id,
            'name' => 'Deleted task Name', 
        ]);

        $response = $this->delete(route('tasks.destroy', $project));

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_new_tesk_is_added_after_existing_task(): void
    {
        $project = Project::factory()->create();

        Task::factory()->create([
            'project_id' => $project->id,
            'name' => 'Task One',
            'priority' => 1,
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'name' => 'Task Two',
            'priority' => 2,
        ]);

        $response = $this->post(route('tasks.store'), [
            'project_id' => $project->id,
            'name' => 'New Task',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'name' => 'New Task',
            'priority' => 3,
        ]);
    }
}
