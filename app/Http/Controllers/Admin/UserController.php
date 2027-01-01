<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * List the users, optionally filtered by name.
     */
    public function index(Request $request): View
    {
        $search = trim((string) ($request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? ''));

        return view('pages::admin.users', [
            'search' => $search,
            'users' => User::query()
                ->when($search !== '', fn (Builder $query) => $query->whereLike('name', "%{$search}%"))
                ->with('userCharacter.character')
                ->latest()
                ->latest('id')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }
}
