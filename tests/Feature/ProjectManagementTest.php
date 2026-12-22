<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string|null>
     */
    private function validProject(): array
    {
        return [
            'title' => 'Campus Map',
            'description' => 'Helps new students find their classrooms.',
            'category' => 'Web App',
            'project_url' => 'https://example.com/campus-map',
            'technologies' => 'PHP, MySQL',
        ];
    }

    public function test_guests_are_asked_to_sign_in(): void
    {
        $project = Project::factory()->create();

        $this->get(route('projects.index'))->assertRedirect(route('login'));
        $this->post(route('projects.store'), $this->validProject())->assertRedirect(route('login'));
        $this->put(route('projects.update', $project), $this->validProject())->assertRedirect(route('login'));
        $this->delete(route('projects.destroy', $project))->assertRedirect(route('login'));

        $this->assertDatabaseCount('projects', 1);
        $this->assertDatabaseMissing('projects', ['title' => 'Campus Map']);
    }

    public function test_signed_in_users_who_are_not_the_owner_are_denied(): void
    {
        $project = Project::factory()->create();

        $this->actingAs(User::factory()->create());

        $this->get(route('projects.index'))
            ->assertForbidden()
            ->assertInertia(fn (Assert $page) => $page->component('AccessDenied'));
        $this->post(route('projects.store'), $this->validProject())->assertForbidden();
        $this->put(route('projects.update', $project), $this->validProject())->assertForbidden();
        $this->delete(route('projects.destroy', $project))->assertForbidden();

        $this->assertDatabaseCount('projects', 1);
        $this->assertDatabaseMissing('projects', ['title' => 'Campus Map']);
    }

    public function test_the_owner_can_open_manage_projects(): void
    {
        Project::factory()->count(2)->create();

        $this->actingAs(User::factory()->owner()->create())
            ->get(route('projects.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('projects/Index')
                ->has('projects', 2)
                ->where('categories', Project::CATEGORIES));
    }

    public function test_the_owner_can_add_a_project(): void
    {
        $this->actingAs(User::factory()->owner()->create())
            ->post(route('projects.store'), $this->validProject())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', $this->validProject());
    }

    public function test_the_owner_can_edit_a_project(): void
    {
        $project = Project::factory()->create();

        $this->actingAs(User::factory()->owner()->create())
            ->put(route('projects.update', $project), $this->validProject())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseCount('projects', 1);
        $this->assertDatabaseHas('projects', ['id' => $project->id, ...$this->validProject()]);
    }

    public function test_the_owner_can_delete_a_project(): void
    {
        $project = Project::factory()->create();

        $this->actingAs(User::factory()->owner()->create())
            ->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_the_project_link_and_technologies_are_optional(): void
    {
        $this->actingAs(User::factory()->owner()->create())
            ->post(route('projects.store'), [...$this->validProject(), 'project_url' => '', 'technologies' => ''])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('projects', ['title' => 'Campus Map', 'project_url' => null, 'technologies' => null]);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function invalidFields(): array
    {
        return [
            'missing title' => ['title', ''],
            'title too long' => ['title', str_repeat('a', 256)],
            'missing description' => ['description', ''],
            'missing category' => ['category', ''],
            'unknown category' => ['category', 'Not a category'],
            'link that is not a url' => ['project_url', 'not-a-link'],
            'link that runs a script' => ['project_url', 'javascript:alert(1)'],
            'technologies too long' => ['technologies', str_repeat('a', 256)],
        ];
    }

    #[DataProvider('invalidFields')]
    public function test_invalid_projects_are_not_saved(string $field, string $value): void
    {
        $this->actingAs(User::factory()->owner()->create())
            ->post(route('projects.store'), [...$this->validProject(), $field => $value])
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_an_invalid_edit_keeps_the_saved_project(): void
    {
        $project = Project::factory()->create(['title' => 'Original title']);

        $this->actingAs(User::factory()->owner()->create())
            ->put(route('projects.update', $project), [...$this->validProject(), 'title' => ''])
            ->assertSessionHasErrors(['title' => 'Please enter a project title.']);

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Original title']);
    }
}
