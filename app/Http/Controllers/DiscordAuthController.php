<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Fortify\Events\TwoFactorAuthenticationChallenged;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class DiscordAuthController extends Controller
{
    /**
     * Send the user to Discord's authorization page.
     */
    public function redirect(): SymfonyRedirectResponse
    {
        return Socialite::driver('discord')->redirect();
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

        $user = User::query()->where('discord_id', $discordUser->getId())->first();

        if (! $user) {
            /** @var \Laravel\Socialite\Two\User $discordUser */
            if (! $discordUser->getEmail() || ($discordUser->getRaw()['verified'] ?? false) !== true) {
                return $this->fail(__('Your Discord account needs a verified email address.'));
            }

            $user = User::query()->where('email', Str::lower($discordUser->getEmail()))->first();

            // Linking an unverified account would let whoever pre-registered this email keep access to it.
            if ($user && (! $user->hasVerifiedEmail() || $user->discord_id)) {
                return $this->fail(__('An account with this email already exists and cannot be linked. Log in with your password instead.'));
            }

            $user = $user ? $this->link($user, $discordUser) : $this->register($discordUser);
        }

        if ($user->hasEnabledTwoFactorAuthentication()) {
            $request->session()->put([
                'login.id' => $user->getKey(),
                'login.remember' => false,
            ]);

            TwoFactorAuthenticationChallenged::dispatch($user);

            return redirect()->route('two-factor.login');
        }

        Auth::login($user);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function link(User $user, SocialiteUser $discordUser): User
    {
        $user->forceFill(['discord_id' => $discordUser->getId()])->save();

        return $user;
    }

    private function register(SocialiteUser $discordUser): User
    {
        $user = new User;

        $user->forceFill([
            'name' => $discordUser->getName(),
            'email' => Str::lower($discordUser->getEmail()),
            'email_verified_at' => now(),
            'password' => Str::password(32),
            'discord_id' => $discordUser->getId(),
        ])->save();

        return $user;
    }

    private function fail(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}
