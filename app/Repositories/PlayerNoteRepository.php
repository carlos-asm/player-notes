<?php

namespace App\Repositories;

use App\Models\PlayerNote;
use App\Models\User;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Support\Collection;

class PlayerNoteRepository implements PlayerNoteRepositoryInterface
{
    public function __construct(
        private readonly PlayerNote $model
    ) {}

    /**
     * @inheritdoc
     */
    public function getByUser(User $user): Collection
    {
        return $this->model
            ->where('user_id', $user->id)
            ->with('author')
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * @inheritdoc
     */
    public function create(User $user, int $authorId, string $content): PlayerNote
    {
        return $this->model->create([
            'user_id' => $user->id,
            'author_id' => $authorId,
            'content' => $content,
        ]);
    }

    public function getAllByRole(int $roleId, bool $paginate = false, int $perPage = 15)
    {
        $query = User::whereHas('roles', function ($q) use ($roleId) {
            $q->where('id', $roleId);
        });

        return $paginate
            ? $query->paginate($perPage)
            : $query->get();
    }

}
