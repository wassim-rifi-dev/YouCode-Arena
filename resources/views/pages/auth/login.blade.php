<x-layouts::arena :title="__('Log in')">
    <h1 class="font-arena-display text-6xl leading-none font-extrabold sm:text-[92px]">
        {{ __('Enter the arena') }}
    </h1>

    <p class="mt-8 max-w-[600px] text-lg leading-8 sm:text-[22px]">
        {{ __("Pick a fighter, challenge the other learners and make it grow until Friday's tournament.") }}
    </p>

    <ul class="mt-6 flex flex-wrap items-end justify-center gap-x-2 sm:gap-x-2.5" aria-hidden="true">
        @foreach (['gardien', 'fleche', 'sage', 'forgeron', 'ninja', 'ombre', 'miroir', 'foudre'] as $character)
            <li>
                <img src="{{ asset("images/characters/{$character}.webp") }}" alt="" class="h-28 w-[88px] origin-bottom cursor-pointer object-contain transition duration-200 ease-out hover:-translate-y-3 hover:scale-110 hover:drop-shadow-[0_0_14px_rgba(255,208,63,0.75)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 motion-reduce:hover:scale-100 sm:h-[150px] sm:w-[120px]">
            </li>
        @endforeach
    </ul>

    @error('discord')
        <p role="alert" class="mt-6 border-2 border-[#ffd03f] px-4 py-2 font-semibold text-[#ffd03f]">{{ $message }}</p>
    @enderror

    <a
        href="{{ route('auth.discord.redirect') }}"
        class="mt-6 inline-flex min-h-[60px] items-center justify-center border border-[#3942a0] bg-[#4752c4] px-10 text-xl font-bold hover:bg-[#3c46ad] focus-visible:outline-4 focus-visible:outline-[#ffd03f] sm:text-[22px]"
        data-test="discord-login-button"
    >
        {{ __('Sign in with Discord') }}
    </a>

    <nav class="mt-14 flex gap-8 text-lg">
        <a href="#" class="underline underline-offset-4 hover:text-[#ffd03f]">{{ __('How it works') }}</a>
        <a href="#" class="underline underline-offset-4 hover:text-[#ffd03f]">{{ __('Tournament') }}</a>
    </nav>
</x-layouts::arena>
