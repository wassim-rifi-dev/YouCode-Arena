<?php

namespace App\Http\Controllers;

use App\Livewire\Actions\Logout;
use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class DiscordAuthController extends Controller
{
    /**
     * Send the user to Discord's authorization page.
     */
    public function redirect(): SymfonyRedirectResponse
    {
        $provider = Socialite::driver('discord');

        if ($provider instanceof AbstractProvider) {
            $provider->setScopes(['identify']);
        }

        return $provider->redirect();
    }

    /**
     * Log in the user returned by Discord.
     */
    public function callback(Request $request): RedirectResponse
    {
        if ($request->has('error')) {
            return $this->fail(__('Discord sign in was cancelled.'));
        }

        try {
            $discordUser = Socialite::driver('discord')->user();
        } catch (InvalidStateException|GuzzleException $exception) {
            report($exception);

            return $this->fail(__('Discord sign in failed. Please try again.'));
        }

        $user = User::query()->where('discord_id', $discordUser->getId())->first() ?? new User;

        if (! $user->exists) {
            $user->forceFill([
                'discord_id' => $discordUser->getId(),
                'name' => $discordUser->getName(),
                'locale' => app()->getLocale(),
            ]);
        }

        $user->forceFill(['avatar' => $discordUser->getAvatar()])->save();

        Auth::login($user);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Log the current user out.
     */
    public function logout(Logout $logout): RedirectResponse
    {
        $logout();

        return redirect()->route('home');
    }

    private function fail(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['discord' => $message]);
    }
}
