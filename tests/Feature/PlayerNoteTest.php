<?php

namespace Tests\Feature;

use App\Models\PlayerNote;
use App\Models\User;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlayerNoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_note_is_saved_correctly_in_database(): void
    {
        $player = User::factory()->create(['name' => 'John Player']);
        $author = User::factory()->create(['name' => 'Support Agent']);

        $repository = app(PlayerNoteRepositoryInterface::class);
        $content = 'Internal note: Player reported issue with login.';

        $note = $repository->create($player, $author->id, $content);

        $this->assertDatabaseHas('player_notes', [
            'id' => $note->id,
            'user_id' => $player->id,
            'author_id' => $author->id,
            'content' => $content,
        ]);

        $this->assertInstanceOf(PlayerNote::class, $note);
        $this->assertEquals($player->id, $note->user_id);
        $this->assertEquals($author->id, $note->author_id);
        $this->assertEquals($content, $note->content);
    }
}
