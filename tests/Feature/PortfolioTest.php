<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_see_saved_projects_with_the_latest_first(): void
    {
        Project::factory()->create(['title' => 'Older project', 'created_at' => now()->subDay()]);
        Project::factory()->create(['title' => 'Newer project', 'created_at' => now()]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Portfolio')
                ->has('projects', 2)
                ->where('projects.0.title', 'Newer project')
                ->where('projects.1.title', 'Older project'));
    }

    public function test_the_portfolio_opens_when_there_are_no_projects(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Portfolio')
                ->has('projects', 0));
    }
}
