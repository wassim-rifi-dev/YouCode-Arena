<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Show the user counts and the latest users.
     */
    public function __invoke(): View
    {
        return view('pages::admin.dashboard', [
            'userCount' => User::query()->count(),
            'withCharacterCount' => User::query()->has('userCharacter')->count(),
            'adminCount' => User::query()->where('is_admin', true)->count(),
            'latestUsers' => User::query()->with('userCharacter.character')->latest()->latest('id')->limit(10)->get(),
        ]);
    }
}
