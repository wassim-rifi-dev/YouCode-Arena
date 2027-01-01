<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Contracts\View\View;

class ChooseCharacterController extends Controller
{
    /**
     * Show the characters the user can choose from.
     */
    public function __invoke(): View
    {
        return view('pages::characters.choose', ['characters' => Character::all()]);
    }
}
