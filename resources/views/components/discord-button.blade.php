<div class="flex flex-col gap-6">
    <flux:button :href="route('auth.discord.redirect')" class="w-full" data-test="discord-login-button">
        {{ __('Continue with Discord') }}
    </flux:button>

    <flux:separator :text="__('or')" />
</div>
