<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class AssignRoles extends Component
{
    public function updateRole(int $userId, string $roleName): void
    {
        $this->authorize('roles.manage');

        $user = User::findOrFail($userId);
        $user->syncRoles([$roleName]);

        session()->flash('message', __('Role updated successfully.'));
    }

    public function render()
    {
        $users = User::with('roles')->orderBy('name')->get();
        $roles = Role::where('guard_name', 'web')->orderBy('name')->get();

        return view('livewire.assign-roles', [
            'users' => $users,
            'roles' => $roles,
        ])->layout('layouts.app');
    }
}
