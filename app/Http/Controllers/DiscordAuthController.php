<?php

namespace App\Http\Controllers;

use App\Jobs\SendDiscordWelcomeMessage;
use App\Livewire\Actions\Logout;
use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as OAuthUser;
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
            $provider->setScopes(['identify', 'guilds.members.read']);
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

        if (! $discordUser instanceof OAuthUser || blank($guildId = config('services.discord.guild_id'))) {
            report('Discord sign in refused: services.discord.guild_id is not configured.');

            return $this->fail(__('Discord sign in failed. Please try again.'));
        }

        try {
            $membership = Http::withToken($discordUser->token)
                ->get("https://discord.com/api/users/@me/guilds/{$guildId}/member");

            if ($membership->notFound()) {
                return $this->fail(__('You must join our Discord server to sign in.'));
            }

            $membership->throw();
        } catch (ConnectionException|RequestException $exception) {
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

        SendDiscordWelcomeMessage::dispatchAfterResponse($user);

        if ($user->is_admin) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        if ($user->userCharacter()->doesntExist()) {
            return redirect()->route('characters.choose');
        }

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
