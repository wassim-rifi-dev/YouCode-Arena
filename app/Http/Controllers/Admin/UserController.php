<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;

class UserController extends Controller
{
    /**
     * List every user.
     */
    public function index(): View
    {
        return view('pages::admin.users', [
            'users' => User::query()->with('userCharacter.character')->latest()->latest('id')->paginate(20),
        ]);
    }
}
