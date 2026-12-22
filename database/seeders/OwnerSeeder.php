<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class OwnerSeeder extends Seeder
{
    /**
     * Create the one portfolio owner, unless there already is one.
     */
    public function run(): void
    {
        if (User::query()->where('is_owner', true)->exists()) {
            return;
        }

        $email = (string) config('portfolio.owner.email');
        $password = (string) config('portfolio.owner.password');

        if ($email === '' || $password === '') {
            throw new RuntimeException('Set OWNER_EMAIL and OWNER_PASSWORD before creating the portfolio owner.');
        }

        if (app()->isProduction() && Str::length($password) < 12) {
            throw new RuntimeException('OWNER_PASSWORD must be at least 12 characters on a hosted app.');
        }

        $owner = User::query()->firstOrNew(['email' => Str::lower($email)]);
        $owner->name = (string) config('portfolio.owner.name');
        $owner->password = $password;
        $owner->is_owner = true;
        $owner->save();
    }
}
