<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Log in to your account')" :description="__('Use your Discord account to continue')" />

        @error('discord')
            <flux:text class="text-center !text-red-600 dark:!text-red-400">{{ $message }}</flux:text>
        @enderror

        <flux:button variant="primary" :href="route('auth.discord.redirect')" class="w-full" data-test="discord-login-button">
            {{ __('Continue with Discord') }}
        </flux:button>
    </div>
</x-layouts::auth>
