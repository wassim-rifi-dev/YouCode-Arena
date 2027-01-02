@php
    // Static data for now: nothing on this page comes from the database yet.
    $player = ['character' => 'Gardien', 'level' => 2, 'xp' => 35, 'xpMax' => 100, 'points' => 180, 'streak' => 2, 'multiplier' => 1.5];
    $stats = [__('Health') => 4, __('Strength') => 3, __('Defense') => 3, __('Speed') => 2];
    $opponents = [
        ['name' => 'Anas', 'character' => 'Miroir', 'level' => 2, 'health' => 116],
        ['name' => 'Nada', 'character' => 'Foudre', 'level' => 3, 'health' => 116],
        ['name' => 'Amine', 'character' => 'Gardien', 'level' => 1, 'health' => 116],
    ];
    $notifications = [
        __(':name challenged you to a duel.', ['name' => 'Nada']),
        __('The tournament starts on Friday.'),
    ];
    $multiplier = app()->getLocale() === 'fr' ? str_replace('.', ',', (string) $player['multiplier']) : (string) $player['multiplier'];
@endphp

<x-layouts::arena :title="__('Arena')" body-class="lg:h-svh lg:overflow-hidden" main-class="flex flex-1 flex-col lg:min-h-0 lg:flex-row">
    <x-slot:header>
        <nav aria-label="{{ __('Main menu') }}" class="order-last flex w-full flex-wrap justify-center gap-1 xl:order-none xl:w-auto" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
            @foreach ([__('Arena'), __('Shop'), __('My character'), __('Leaderboard')] as $item)
                <a
                    href="{{ $loop->first ? route('dashboard') : '#' }}"
                    @class(['flex min-h-11 items-center px-3 text-[15px] font-bold', 'bg-black text-white' => $loop->first, 'hover:bg-zinc-100' => ! $loop->first])
                    @if ($loop->first) aria-current="page" @endif
                >{{ $item }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            <div class="w-[150px]">
                <div class="flex justify-between text-[15px]">
                    <span class="font-bold">{{ __('Level :level', ['level' => $player['level']]) }}</span>
                    <span>{{ $player['xp'] }}/{{ $player['xpMax'] }} XP</span>
                </div>
                <div role="progressbar" aria-label="XP" aria-valuenow="{{ $player['xp'] }}" aria-valuemin="0" aria-valuemax="{{ $player['xpMax'] }}" class="h-2.5 bg-[#dbe3ec]">
                    <div class="h-full bg-[#1e68a8]" style="width: {{ $player['xp'] / $player['xpMax'] * 100 }}%"></div>
                </div>
            </div>
            <span class="bg-[#ffd03f] px-3 py-1 text-[15px] font-bold">{{ __(':points points', ['points' => $player['points']]) }}</span>

            <details name="header-menu" class="relative" onkeydown="if (event.key === 'Escape') this.open = false">
                <summary
                    class="relative flex size-11 cursor-pointer list-none items-center justify-center border-2 border-black hover:bg-zinc-100 focus-visible:outline-4 focus-visible:outline-[#ffd03f] [&::-webkit-details-marker]:hidden"
                    aria-label="{{ __('Notifications') }} ({{ count($notifications) }})"
                >
                    <flux:icon.bell class="size-5" />
                    <span class="absolute -end-2 -top-2 flex size-5 items-center justify-center rounded-full bg-[#c50000] text-xs font-bold text-white" aria-hidden="true">{{ count($notifications) }}</span>
                </summary>

                <div
                    class="absolute start-1/2 top-full z-10 mt-2 w-72 -translate-x-1/2 border-2 border-black bg-white shadow-lg"
                    dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
                >
                    <h2 class="border-b-2 border-black px-4 py-2 font-bold">{{ __('Notifications') }}</h2>
                    <ul class="divide-y divide-[#dbe3ec] text-[15px]">
                        @foreach ($notifications as $notification)
                            <li class="px-4 py-3">{{ $notification }}</li>
                        @endforeach
                    </ul>
                </div>
            </details>
        </div>
    </x-slot:header>

    <aside class="flex shrink-0 flex-col items-center justify-start bg-[#0d2343] px-6 py-10 text-center lg:w-[408px] lg:overflow-y-auto lg:py-[3svh]">
        <div class="relative flex w-full max-w-[360px] justify-center p-8 lg:p-[2.5svh]">
            <span class="absolute start-0 top-0 size-16 border-s-[9px] border-t-[9px] border-white" aria-hidden="true"></span>
            <span class="absolute end-0 bottom-0 size-16 border-e-[9px] border-b-[9px] border-white" aria-hidden="true"></span>
            <img src="{{ asset('images/characters/'.Str::slug($player['character']).'.webp') }}" alt="{{ $player['character'] }}" class="h-[340px] w-auto object-contain lg:h-[clamp(110px,34svh,340px)]">
        </div>

        <h2 class="mt-5 font-arena-display text-5xl lg:mt-[1.5svh] leading-none font-extrabold">{{ __('You') }}</h2>
        <p class="text-lg">{{ __(':character, Level :level', ['character' => $player['character'], 'level' => $player['level']]) }}</p>

        <dl class="mt-3 grid w-full max-w-[280px] grid-cols-[80px_1fr_24px] items-center gap-x-3 gap-y-1 text-start">
            @foreach ($stats as $label => $value)
                <dt>{{ $label }}</dt>
                <dd class="h-2.5 bg-[#274673]" aria-hidden="true">
                    <div class="h-full bg-[#ffd03f]" style="width: {{ $value * 10 }}%"></div>
                </dd>
                <dd class="text-end font-bold">{{ $value }}</dd>
            @endforeach
        </dl>

        <p class="mt-3 bg-[#ffd03f] px-4 py-1.5 font-bold text-black">{{ __('Win streak: :count, XP × :multiplier', ['count' => $player['streak'], 'multiplier' => $multiplier]) }}</p>
    </aside>

    <section class="min-w-0 flex-1 bg-white px-4 py-8 text-black sm:px-8 lg:overflow-y-auto lg:py-[3svh]">
        <h1 class="font-arena-display text-5xl leading-none font-extrabold sm:text-[58px]">{{ __('Who do you want to challenge?') }}</h1>
        <p class="mt-3 text-lg">{{ __('Only players close to your level appear.') }}</p>

        <input
            type="search"
            placeholder="{{ __('Search by name') }}"
            aria-label="{{ __('Search by name') }}"
            autocomplete="off"
            class="mt-4 min-h-11 w-full max-w-sm border-2 border-black bg-white px-3 scheme-light focus-visible:outline-4 focus-visible:outline-[#ffd03f] lg:mt-[2svh]"
            oninput="
                const search = this.value.trim().toLowerCase();
                const opponents = [...document.querySelectorAll('[data-opponent]')];
                opponents.forEach((opponent) => opponent.hidden = ! opponent.dataset.opponent.includes(search));
                document.getElementById('no-opponent').hidden = opponents.some((opponent) => ! opponent.hidden);
            "
        >
        <p id="no-opponent" role="status" class="mt-4 text-lg font-semibold" hidden>{{ __('No user found.') }}</p>

        <ul class="mt-4 flex flex-col gap-3.5 lg:mt-[2svh] lg:gap-[1.5svh]">
            @foreach ($opponents as $opponent)
                <li data-opponent="{{ mb_strtolower($opponent['name']) }}" class="flex flex-wrap items-center gap-4 border-[3px] border-black p-4 sm:gap-6 lg:py-[1.5svh]">
                    <img src="{{ asset('images/characters/'.Str::slug($opponent['character']).'.webp') }}" alt="" class="h-[122px] w-[108px] -scale-x-100 object-contain lg:h-[clamp(56px,13svh,122px)]">
                    <div class="min-w-0 flex-1">
                        <h2 class="text-3xl font-bold">{{ $opponent['name'] }}</h2>
                        <p class="text-[17px]">{{ __(':character, Level :level, :health HP', $opponent) }}</p>
                    </div>
                    <button type="button" class="min-h-[54px] cursor-pointer bg-[#c50000] px-9 text-xl font-bold text-white hover:bg-[#a00000] focus-visible:outline-4 focus-visible:outline-[#ffd03f]">
                        {{ __('Challenge') }}
                    </button>
                </li>
            @endforeach
        </ul>
    </section>
</x-layouts::arena>
