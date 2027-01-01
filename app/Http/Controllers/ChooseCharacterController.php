<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChooseCharacterController extends Controller
{
    /**
     * Show the characters to a player who has not chosen one yet.
     */
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        if ($request->user()->userCharacter()->exists()) {
            return redirect()->route('dashboard');
        }

        return view('pages::characters.choose', ['characters' => Character::all()]);
    }

    /**
     * Give the user the chosen character. The choice cannot be changed afterwards.
     */
    public function store(Request $request, Character $character): RedirectResponse
    {
        $request->user()->userCharacter()->firstOrCreate([], [
            'character_id' => $character->id,
            'health' => $character->health,
            'power' => $character->power,
            'defense' => $character->defense,
        ]);

        return redirect()->route('dashboard');
    }
}
