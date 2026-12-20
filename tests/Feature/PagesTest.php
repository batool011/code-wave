<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true; // runs DatabaseSeeder → ContentSeeder

    public function test_content_is_seeded_into_database(): void
    {
        $this->assertDatabaseCount('projects', 6);
        $this->assertDatabaseCount('services', 6);
        $this->assertSame('Code Wave', setting('name'));
    }

    public function test_public_pages_load_from_database(): void
    {
        $project = Project::first();

        $this->get('/')->assertOk()->assertSee('Code Wave')->assertSee('Web Development');
        $this->get('/projects')->assertOk()->assertSee($project->title);
        $this->get("/projects/{$project->slug}")->assertOk()->assertSee($project->summary);
        $this->get('/contact')->assertOk();
    }

    public function test_unpublished_and_unknown_projects_return_404(): void
    {
        $project = Project::first();
        $project->update(['is_published' => false]);

        $this->get("/projects/{$project->slug}")->assertNotFound();
        $this->get('/projects/does-not-exist')->assertNotFound();
    }

    public function test_contact_form_saves_message(): void
    {
        $this->post('/contact', [
            'name'    => 'Test Client',
            'email'   => 'client@example.com',
            'message' => 'We need a mobile app for our shop.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'client@example.com']);
    }

    public function test_contact_form_validates(): void
    {
        $this->post('/contact', [])->assertSessionHasErrors(['name', 'email', 'message']);
    }
}
