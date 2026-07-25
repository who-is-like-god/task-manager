<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Project;

class ProjectTest extends TestCase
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

    public function test_user_can_view_projects_page(): void
    {
        $response = $this->get(route('projects.index'));
        $response->assertStatus(200);
    }

    public function test_user_can_create_a_project(): void
    {
        $response = $this->post(route('projects.store'), [
            'name' => 'Project A',
        ]);

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'name' => 'Project A',
        ]);
    }

    public function test_project_name_is_requird(): void
    {
        $response = $this->post(route('projects.store'), [
            'name' => '',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_user_can_update_a_project(): void
    {
        $project = Project::factory()->create([
            'name' => 'Old project name'
        ]);

        $response = $this->put(route('projects.update', $project), [
            'name' => 'Updated Project Name',
        ]);

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'name' => 'Updated Project Name',
        ]);
    }

    public function test_user_can_delete_a_project(): void
    {
        $project = Project::factory()->create();

        $response = $this->delete(route('projects.destroy', $project));

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
        ]);
    }
}
