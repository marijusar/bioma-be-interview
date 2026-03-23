<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder
{
    /**
     * Seed 10 million users into the database.
     */
    public function run(): void
    {
        $total = 1_000_000;

        $this->command->info("Seeding {$total} users...");

        $startTime = microtime(true);

        for ($i = 0; $i < $total; $i++) {
            User::create([
                'name' => fake()->name(),
                'email' => "user{$i}@example.com",
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
            ]);

            if ($i % 10_000 === 0 && $i > 0) {
                $elapsed = round(microtime(true) - $startTime, 2);
                $this->command->info("Inserted {$i} users in {$elapsed}s");
            }
        }

        $totalTime = round(microtime(true) - $startTime, 2);
        $this->command->info("Done! Inserted {$total} users in {$totalTime}s");
    }
}
