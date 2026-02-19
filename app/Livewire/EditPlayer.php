<?php

namespace App\Livewire;

use App\Models\User;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use Livewire\Attributes\Rule;
use Livewire\Component;

class EditPlayer extends Component
{
    public User $player;

    #[Rule(['required', 'string', 'max:255'])]
    public string $name = '';

    #[Rule(['required', 'email'])]
    public string $email = '';

    public string $password = '';

    public function mount(User $player): void
    {
        $this->player = $player;
        $this->name = $player->name;
        $this->email = $player->email;
    }

    public function save(): void
    {
        $this->authorize('players.manage');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $this->player->id],
        ];

        if (! empty($this->password)) {
            $rules['password'] = ['string', 'min:8'];
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if (! empty($this->password)) {
            $data['password'] = $this->password;
        }

        $repository = app(PlayerRepositoryInterface::class);
        $repository->update($this->player, $data);

        session()->flash('message', __('Player updated successfully.'));

        $this->redirect(route('players.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.edit-player')
            ->layout('layouts.app');
    }
}
