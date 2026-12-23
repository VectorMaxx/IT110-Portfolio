<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // The hosted app runs this on every start, so my projects are added only
        // the first time. Projects I delete later stay deleted.
        if (User::query()->where('is_owner', true)->doesntExist()) {
            DB::transaction(fn () => $this->call([OwnerSeeder::class, ProjectSeeder::class]));
        }

        // A second account that is not the owner, for the access check on your own computer.
        if (app()->isLocal()) {
            User::query()->firstOrCreate(
                ['email' => 'visitor@example.com'],
                ['name' => 'Demo Visitor', 'password' => 'password'],
            );
        }
    }
}
