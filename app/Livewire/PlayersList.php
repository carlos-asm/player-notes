<?php

namespace App\Livewire;

use App\Repositories\Contracts\PlayerRepositoryInterface;
use Livewire\Component;
use Livewire\WithPagination;

class PlayersList extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function delete(int $id): void
    {
        $this->authorize('players.manage');

        $repository = app(PlayerRepositoryInterface::class);
        $player = $repository->find($id);

        if ($player) {
            $repository->delete($player);
            session()->flash('message', __('Player deleted successfully.'));
        }
    }

    public function render()
    {
        $repository = app(PlayerRepositoryInterface::class);

        $players = $repository->searchByRole(
            roleId: 3,
            search: $this->search,
            perPage: 10
        );


        return view('livewire.players-list', compact('players'))
            ->layout('layouts.app');
    }
}
