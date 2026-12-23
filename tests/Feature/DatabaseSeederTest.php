<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['portfolio.owner' => [
            'name' => 'Demo Owner',
            'email' => 'owner@example.com',
            'password' => 'a-test-password',
        ]]);
    }

    public function test_a_new_portfolio_starts_with_the_owner_and_projects(): void
    {
        $this->seed();

        $this->assertTrue(User::query()->sole()->is_owner);
        $this->assertSame('Handwritten Digit Recognition', Project::query()->latest('id')->value('title'));
    }

    public function test_deleted_projects_stay_deleted_after_a_restart(): void
    {
        $this->seed();
        Project::query()->delete();

        $this->seed();

        $this->assertDatabaseEmpty('projects');
        $this->assertDatabaseCount('users', 1);
    }
}
