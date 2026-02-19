<?php

namespace App\Repositories\Contracts;

use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PlayerNoteRepositoryInterface
{
    /**
     * Get all notes for a given player (user), ordered by most recent first.
     *
     * @return Collection<int, PlayerNote>
     */
    public function getByUser(User $user): Collection;

    /**
     * Create a new player note.
     */
    public function create(User $user, int $authorId, string $content): PlayerNote;
}
