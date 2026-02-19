<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;

class PlayerNotesController extends Controller
{
    public function show(User $player): View
    {
        return view('player-notes', ['player' => $player]);
    }
}
