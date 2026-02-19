<?php

use App\Http\Controllers\PlayerNotesController;
use App\Livewire\AssignRoles;
use App\Livewire\CreatePlayer;
use App\Livewire\EditPlayer;
use App\Livewire\PlayersList;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth'])->group(function () {
    Route::get('/players', PlayersList::class)->name('players.index');
    Route::get('/players/create', CreatePlayer::class)->name('players.create')->middleware('can:players.manage');
    Route::get('/players/{player}/edit', EditPlayer::class)->name('players.edit')->middleware('can:players.manage');
    Route::get('/players/{player}/notes', [PlayerNotesController::class, 'show'])->name('player-notes.show');

    Route::get('/admin/assign-roles', AssignRoles::class)->name('roles.assign')
        ->middleware('can:roles.manage');
});

require __DIR__.'/auth.php';
