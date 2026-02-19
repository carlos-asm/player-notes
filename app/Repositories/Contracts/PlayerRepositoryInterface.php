<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PlayerRepositoryInterface
{
    /**
     * Get all players (users) with optional pagination.
     *
     * @return Collection<int, User>|LengthAwarePaginator
     */
    public function getAll(bool $paginate = false, int $perPage = 15): Collection|LengthAwarePaginator;

    /**
     * Retrieve users that have been assigned a specific role by its
     * database identifier. The callers can request a paginated result set.
     *
     * @param int $roleId
     * @param bool $paginate
     * @param int $perPage
     *
     * @return Collection<int, User>|LengthAwarePaginator
     */
    public function getAllByRole(int $roleId, bool $paginate = false, int $perPage = 15): Collection|LengthAwarePaginator;

    /**
     * Find a player by ID.
     */
    public function find(int $id): ?User;

    /**
     * Create a new player.
     */
    public function create(array $data): User;

    /**
     * Update a player.
     */
    public function update(User $player, array $data): User;

    /**
     * Delete a player.
     */
    public function delete(User $player): bool;
}
