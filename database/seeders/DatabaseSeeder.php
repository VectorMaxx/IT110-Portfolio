<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(OwnerSeeder::class);

        // Sample data for trying the app on your own computer.
        if (app()->isLocal()) {
            $this->call(ProjectSeeder::class);

            // A second account that is not the owner, for the access check.
            User::query()->firstOrCreate(
                ['email' => 'visitor@example.com'],
                ['name' => 'Demo Visitor', 'password' => 'password'],
            );
        }
    }
}
