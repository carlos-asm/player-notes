<?php

namespace App\Livewire;

use App\Models\User;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use App\Models\PlayerNote;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Rule;
use Livewire\Component;

class PlayerNotesList extends Component
{
    public User $player;

    #[Rule(['required', 'string', 'max:' . PlayerNote::MAX_CONTENT_LENGTH])]
    public string $content = '';

    public function mount(User $player): void
    {
        $this->player = $player;
    }

    public function save(): void
    {
        $this->validate();

        $repository = app(PlayerNoteRepositoryInterface::class);
        $repository->create($this->player, (int) auth()->id(), trim($this->content));

        $this->content = '';
        $this->dispatch('note-added');
    }

    public function getNotesProperty(): \Illuminate\Support\Collection
    {
        $repository = app(PlayerNoteRepositoryInterface::class);

        return $repository->getByUser($this->player);
    }

    public function canAddNote(): bool
    {
        return auth()->check() && auth()->user()->can('player-notes.create');
    }

    public function render(): View
    {
        return view('livewire.player-notes-list');
    }
}
