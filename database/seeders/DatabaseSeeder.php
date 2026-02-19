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
        $this->call([
            RoleSeeder::class,
        ]);

        // Admin: can assign roles and create notes
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);
        $admin->assignRole('admin');

        // Support: can create notes
        $support = User::factory()->create([
            'name' => 'Support Agent',
            'email' => 'support@example.com',
        ]);
        $support->assignRole('support');

        // Player: view only
        $player = User::factory()->create([
            'name' => 'Player',
            'email' => 'player@example.com',
        ]);
        $player->assignRole('player');

        // Users and player notes (Faker data)
        $this->call(PlayerNoteSeeder::class);
    }
}
