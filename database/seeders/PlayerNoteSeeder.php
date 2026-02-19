<?php

namespace Database\Seeders;

use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlayerNoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = User::all();
        $players = User::factory(5)->create();

        foreach ($players as $player) {
            PlayerNote::factory(rand(2, 5))
                ->for($player, 'user')
                ->for($authors->random(), 'author')
                ->create();
        }

        // Add notes for initial users (support agent, demo user)
        foreach (User::orderBy('id')->limit(2)->get() as $player) {
            $otherAuthors = $authors->reject(fn ($u) => $u->id === $player->id);
            if ($otherAuthors->isNotEmpty()) {
                PlayerNote::factory(rand(1, 3))
                    ->for($player, 'user')
                    ->for($otherAuthors->random(), 'author')
                    ->create();
            }
        }
    }
}
