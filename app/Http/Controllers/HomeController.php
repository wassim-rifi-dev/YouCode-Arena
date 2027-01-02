<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the player's character and the opponents close to their level.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $player = $user->userCharacter()->with('character')->first();

        if ($player === null) {
            return redirect()->route('characters.choose');
        }

        $range = config()->integer('arena.opponent_level_range');

        return view('dashboard', [
            'user' => $user,
            'player' => $player,
            'xpMax' => config()->integer('arena.xp_per_level'),
            'statMaximums' => [
                'health' => (int) Character::query()->max('health'),
                'power' => (int) Character::query()->max('power'),
                'defense' => (int) Character::query()->max('defense'),
            ],
            'opponents' => User::query()
                ->whereKeyNot($user->id)
                ->where('is_admin', false)
                ->whereHas('userCharacter', fn (Builder $query) => $query->whereBetween('level', [$player->level - $range, $player->level + $range]))
                ->with('userCharacter.character')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
