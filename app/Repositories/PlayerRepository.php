<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\PlayerNote;

class PlayerRepository implements PlayerRepositoryInterface
{
    public function getAll(bool $paginate = false, int $perPage = 15): Collection|LengthAwarePaginator
    {
        $query = User::query()->orderBy('name');

        return $paginate ? $query->paginate($perPage) : $query->get();
    }

    public function getAllByRole(int $roleId, bool $paginate = false, int $perPage = 15): Collection|LengthAwarePaginator
    {

        $query = User::whereHas('roles', function ($q) use ($roleId) {
            $q->where('id', $roleId);
        })->orderBy('name');

        return $paginate
            ? $query->paginate($perPage)
            : $query->get();
    }

    public function searchByRole(int $roleId, string $search = '', int $perPage = 10)
    {
        return User::role($roleId)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->paginate($perPage);
    }


    public function find(int $id): ?User
    {
        return User::find($id);
    }

    public function create(array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return User::create($data);
    }

    public function update(User $player, array $data): User
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $player->update($data);

        return $player->fresh();
    }

    public function delete(User $player): bool
    {
        return (bool) $player->delete();
    }
}
