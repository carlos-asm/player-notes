<?php

namespace App\Livewire;

use App\Repositories\Contracts\PlayerRepositoryInterface;
use Livewire\Attributes\Rule;
use Livewire\Component;

class CreatePlayer extends Component
{
    #[Rule(['required', 'string', 'max:255'])]
    public string $name = '';

    #[Rule(['required', 'email', 'unique:users,email'])]
    public string $email = '';

    #[Rule(['required', 'string', 'min:8'])]
    public string $password = '';

    public function save(): void
    {
        $this->authorize('players.manage');

        $this->validate();

        $repository = app(PlayerRepositoryInterface::class);
        $repository->create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ]);

        session()->flash('message', __('Player created successfully.'));

        $this->redirect(route('players.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.create-player')
            ->layout('layouts.app');
    }
}
