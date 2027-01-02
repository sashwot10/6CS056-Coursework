<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Create one test account for each role. Safe to run more than once.
     */
    public function run(): void
    {
        $password = config('seed.password');

        if (! $password) {
            throw new RuntimeException('Set SEED_PASSWORD in .env before seeding.');
        }

        foreach (['admin', 'guide', 'trekker'] as $role) {
            // Find the account by email, or make a new one.
            $user = User::firstOrNew(['email' => $role.'@example.com']);

            $user->name = 'Test '.ucfirst($role);
            $user->password = $password;
            $user->role = $role; // Set directly because role is not fillable.
            $user->save();
        }
    }
}
