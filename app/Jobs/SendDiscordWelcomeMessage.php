<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class SendDiscordWelcomeMessage
{
    use Dispatchable;

    public function __construct(public User $user) {}

    /**
     * Send the user a direct message from the bot. A failure never blocks the sign in.
     */
    public function handle(): void
    {
        $token = config('services.discord.bot_token');

        if (blank($token)) {
            report('Discord welcome message skipped: services.discord.bot_token is not configured.');

            return;
        }

        $discord = Http::baseUrl('https://discord.com/api/v10')->withToken($token, 'Bot')->timeout(5);

        try {
            $channelId = $discord->post('users/@me/channels', ['recipient_id' => $this->user->discord_id])
                ->throw()
                ->json('id');

            $discord->post("channels/{$channelId}/messages", [
                'content' => __('Welcome to YouCode Arena, :name!', ['name' => $this->user->name], $this->user->locale),
                'allowed_mentions' => ['parse' => []],
            ])->throw();
        } catch (ConnectionException|RequestException $exception) {
            report($exception);
        }
    }
}
