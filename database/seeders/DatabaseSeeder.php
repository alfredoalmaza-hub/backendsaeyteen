<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed zones and chapels
        $this->call([
            ZoneSeeder::class,
            ChapelSeeder::class,
        ]);

        // Create a test president user
        User::factory()->create([
            'username' => 'president',
            'email' => 'president@asrecruitment.com',
            'password' => bcrypt('password'),
            'role' => 'President',
        ]);

        // Create a test officer user
        User::factory()->create([
            'username' => 'secretary',
            'email' => 'secretary@asrecruitment.com',
            'password' => bcrypt('password'),
            'role' => 'Secretary',
        ]);
    }
}
