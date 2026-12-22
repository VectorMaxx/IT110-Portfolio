<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\OwnerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class OwnerSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_one_owner_from_the_settings(): void
    {
        config(['portfolio.owner' => [
            'name' => 'Demo Owner',
            'email' => 'Owner@Example.com',
            'password' => 'a-test-password',
        ]]);

        $this->seed(OwnerSeeder::class);
        $this->seed(OwnerSeeder::class);

        $owner = User::query()->sole();

        $this->assertTrue($owner->is_owner);
        $this->assertSame('owner@example.com', $owner->email);
        $this->assertTrue(Hash::check('a-test-password', $owner->password));
    }

    public function test_it_stops_when_the_owner_settings_are_missing(): void
    {
        config(['portfolio.owner' => ['name' => 'Demo Owner', 'email' => null, 'password' => null]]);

        $this->expectException(RuntimeException::class);

        $this->seed(OwnerSeeder::class);
    }
}
