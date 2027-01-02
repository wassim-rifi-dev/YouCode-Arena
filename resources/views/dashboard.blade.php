@php
    $stats = [
        'health' => __('Health'),
        'power' => __('Strength'),
        'defense' => __('Defense'),
    ];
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
                    <span class="font-bold">{{ __('Level :level', ['level' => $player->level]) }}</span>
                    <span>{{ $player->xp }}/{{ $xpMax }} XP</span>
                </div>
                <div role="progressbar" aria-label="XP" aria-valuenow="{{ $player->xp }}" aria-valuemin="0" aria-valuemax="{{ $xpMax }}" class="h-2.5 bg-[#dbe3ec]">
                    <div class="h-full bg-[#1e68a8]" style="width: {{ min(100, $player->xp / $xpMax * 100) }}%"></div>
                </div>
            </div>
            <span class="bg-[#ffd03f] px-3 py-1 text-[15px] font-bold">{{ __(':points points', ['points' => $user->points]) }}</span>

            <details name="header-menu" class="relative" onkeydown="if (event.key === 'Escape') this.open = false">
                <summary
                    class="relative flex size-11 cursor-pointer list-none items-center justify-center border-2 border-black hover:bg-zinc-100 focus-visible:outline-4 focus-visible:outline-[#ffd03f] [&::-webkit-details-marker]:hidden"
                    aria-label="{{ __('Notifications') }}"
                >
                    <flux:icon.bell class="size-5" />
                </summary>

                <div
                    class="absolute start-1/2 top-full z-10 mt-2 w-72 -translate-x-1/2 border-2 border-black bg-white shadow-lg"
                    dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
                >
                    <h2 class="border-b-2 border-black px-4 py-2 font-bold">{{ __('Notifications') }}</h2>
                    <p class="px-4 py-6 text-center text-[15px] text-zinc-600">{{ __('No notifications yet.') }}</p>
                </div>
            </details>
        </div>
    </x-slot:header>

    <aside class="flex shrink-0 flex-col items-center justify-start bg-[#0d2343] px-6 py-10 text-center lg:w-[408px] lg:overflow-y-auto lg:py-[3svh]">
        <div class="relative flex w-full max-w-[360px] justify-center p-8 lg:p-[2.5svh]">
            <span class="absolute start-0 top-0 size-16 border-s-[9px] border-t-[9px] border-white" aria-hidden="true"></span>
            <span class="absolute end-0 bottom-0 size-16 border-e-[9px] border-b-[9px] border-white" aria-hidden="true"></span>
            <img src="{{ asset('images/characters/'.Str::slug($player->character->name).'.webp') }}" alt="{{ $player->character->name }}" class="h-[340px] w-auto object-contain lg:h-[clamp(110px,34svh,340px)]">
        </div>

        <h2 class="mt-5 font-arena-display text-5xl lg:mt-[1.5svh] leading-none font-extrabold">{{ __('You') }}</h2>
        <p class="text-lg">{{ __(':character, Level :level', ['character' => $player->character->name, 'level' => $player->level]) }}</p>

        <dl class="mt-3 grid w-full max-w-[280px] grid-cols-[80px_1fr_32px] items-center gap-x-3 gap-y-1 text-start">
            @foreach ($stats as $stat => $label)
                <dt>{{ $label }}</dt>
                <dd class="h-2.5 bg-[#274673]" aria-hidden="true">
                    <div class="h-full bg-[#ffd03f]" style="width: {{ min(100, $player->$stat / max(1, $statMaximums[$stat]) * 100) }}%"></div>
                </dd>
                <dd class="text-end font-bold">{{ $player->$stat }}</dd>
            @endforeach
        </dl>

        <p class="mt-3 bg-[#ffd03f] px-4 py-1.5 font-bold text-black">{{ __('Win streak: :count', ['count' => $user->streak]) }}</p>
    </aside>

    <section class="min-w-0 flex-1 bg-white px-4 py-8 text-black sm:px-8 lg:overflow-y-auto lg:py-[3svh]">
        <h1 class="font-arena-display text-5xl leading-none font-extrabold sm:text-[58px]">{{ __('Who do you want to challenge?') }}</h1>
        <p class="mt-3 text-lg">{{ __('Only players close to your level appear.') }}</p>

        @if ($opponents->isEmpty())
            <div class="mt-6 flex flex-col items-center gap-3 border-[3px] border-dashed border-black px-6 py-10 text-center lg:mt-[3svh]">
                <span class="flex size-20 items-center justify-center rounded-full bg-[#ffd03f]" aria-hidden="true">
                    <flux:icon.users class="size-10" />
                </span>
                <h2 class="font-arena-display text-4xl leading-none font-extrabold">{{ __('No opponent yet') }}</h2>
                <p class="max-w-sm text-lg">{{ __('No other player is close to your level for now. Come back soon!') }}</p>
                <div class="mt-2 flex flex-wrap justify-center gap-3">
                    <x-invite-button class="min-h-[54px] text-lg" />
                    <a href="{{ route('dashboard') }}" class="flex min-h-[54px] items-center bg-black px-8 text-lg font-bold text-white hover:bg-zinc-800 focus-visible:outline-4 focus-visible:outline-[#ffd03f]">{{ __('Refresh') }}</a>
                </div>
            </div>
        @else
            <div class="mt-4 flex flex-wrap gap-3 lg:mt-[2svh]">
                <input
                    type="search"
                    placeholder="{{ __('Search by name') }}"
                    aria-label="{{ __('Search by name') }}"
                    autocomplete="off"
                    class="min-h-11 w-full max-w-sm border-2 border-black bg-white px-3 scheme-light focus-visible:outline-4 focus-visible:outline-[#ffd03f]"
                    oninput="
                        const search = this.value.trim().toLowerCase();
                        const opponents = [...document.querySelectorAll('[data-opponent]')];
                        opponents.forEach((opponent) => opponent.hidden = ! opponent.dataset.opponent.includes(search));
                        document.getElementById('no-opponent').hidden = opponents.some((opponent) => ! opponent.hidden);
                    "
                >
                <x-invite-button class="min-h-11" />
            </div>
            <p id="no-opponent" role="status" class="mt-4 text-lg font-semibold" hidden>{{ __('No user found.') }}</p>

            <ul class="mt-4 flex flex-col gap-3.5 lg:mt-[2svh] lg:gap-[1.5svh]">
                @foreach ($opponents as $opponent)
                    <li data-opponent="{{ mb_strtolower($opponent->name) }}" class="flex flex-wrap items-center gap-4 border-[3px] border-black p-4 sm:gap-6 lg:py-[1.5svh]">
                        <img src="{{ asset('images/characters/'.Str::slug($opponent->userCharacter->character->name).'.webp') }}" alt="" class="h-[122px] w-[108px] -scale-x-100 object-contain lg:h-[clamp(56px,13svh,122px)]">
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate text-3xl font-bold">{{ $opponent->name }}</h2>
                            <p class="text-[17px]">{{ __(':character, Level :level, :health HP', ['character' => $opponent->userCharacter->character->name, 'level' => $opponent->userCharacter->level, 'health' => $opponent->userCharacter->health]) }}</p>
                        </div>
                        <button type="button" class="min-h-[54px] cursor-pointer bg-[#c50000] px-9 text-xl font-bold text-white hover:bg-[#a00000] focus-visible:outline-4 focus-visible:outline-[#ffd03f]">
                            {{ __('Challenge') }}
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-layouts::arena>
