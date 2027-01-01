@php
    // Look and ability text of each character. Their stats come from the database.
    $styles = [
        'gardien' => ['color' => 'bg-[#cde3f7]', 'power' => __('Shield.'), 'description' => __('The next hit you take hurts half as much.')],
        'fleche' => ['color' => 'bg-[#d3eedd]', 'power' => __('Double strike.'), 'description' => __('Your next hit counts double.')],
        'sage' => ['color' => 'bg-[#e6d7f4]', 'power' => __('50:50.'), 'description' => __('Removes two answers. Twice per duel.')],
        'forgeron' => ['color' => 'bg-[#fbe3c4]', 'power' => __('Heal.'), 'description' => __('Restore 26 HP.')],
        'ninja' => ['color' => 'bg-[#d9dde8]', 'power' => __('Freeze.'), 'description' => __('Your opponent cannot answer this question.')],
        'ombre' => ['color' => 'bg-[#f3d3db]', 'power' => __('Drain.'), 'description' => __('Your next hit heals you by the same amount.')],
        'miroir' => ['color' => 'bg-[#eef1f6]', 'power' => __('Mirror.'), 'description' => __('Reflects 60% of the next hit you take.')],
        'foudre' => ['color' => 'bg-[#cdeef3]', 'power' => __('Lightning.'), 'description' => __('16 damage right away.')],
    ];

    // Each stat with its label and the smallest value that fills its bar.
    $stats = [
        'health' => [__('Health'), max(100, $characters->max('health'))],
        'power' => [__('Strength'), max(30, $characters->max('power'))],
        'defense' => [__('Defense'), max(10, $characters->max('defense'))],
    ];

    $characters = $characters->sortBy(
        fn ($character) => array_search(Str::slug($character->name), array_keys($styles))
    );

    $totals = $characters->map(fn ($character) => $character->health + $character->power + $character->defense)->unique();
@endphp

<x-layouts::arena :title="__('Choose your fighter')" main-class="w-full flex-1 px-4 py-6 sm:px-7">
    <h1 class="font-arena-display text-4xl leading-none font-extrabold sm:text-5xl">{{ __('Who will fight for you?') }}</h1>

    @if ($totals->count() === 1)
        <p class="mt-4 text-lg sm:text-[19px]">{{ __('Everyone starts with :points points. Only the split changes.', ['points' => $totals->first()]) }}</p>
    @endif

    <ul class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($characters as $character)
            @php
                $slug = Str::slug($character->name);
                $style = $styles[$slug] ?? ['color' => 'bg-[#eef1f6]', 'power' => '', 'description' => ''];
            @endphp

            <li class="group flex flex-col bg-white text-black">
                <div class="flex h-[174px] items-center justify-center {{ $style['color'] }}">
                    <img
                        src="{{ asset("images/characters/{$slug}.webp") }}"
                        alt=""
                        class="h-[166px] w-auto object-contain transition duration-200 ease-out group-hover:scale-110 motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                    >
                </div>

                <div class="flex flex-1 flex-col p-3.5">
                    <h2 class="font-arena-display text-[32px] leading-none font-extrabold">{{ $character->name }}</h2>

                    <p class="mt-2 min-h-10 text-[15px] leading-5">
                        <strong>{{ $style['power'] }}</strong> {{ $style['description'] }}
                    </p>

                    <dl class="mt-2 flex flex-col gap-0.5 text-sm">
                        @foreach ($stats as $attribute => [$stat, $maximum])
                            <div class="flex items-center gap-2">
                                <dt class="w-[72px] shrink-0">{{ $stat }}</dt>
                                <dd class="flex flex-1 items-center gap-4">
                                    <span class="h-2.5 flex-1 bg-[#dbe3ec]" aria-hidden="true">
                                        <span class="block h-full bg-[#1e68a8]" style="width: {{ $character->{$attribute} / $maximum * 100 }}%"></span>
                                    </span>
                                    <span class="w-7 text-end font-bold">{{ $character->{$attribute} }}</span>
                                </dd>
                            </div>
                        @endforeach
                    </dl>

                    <form method="POST" action="{{ route('characters.store', $character) }}" class="mt-2.5 flex flex-col">
                        @csrf
                        <button type="submit" class="min-h-11 cursor-pointer bg-black text-lg font-bold text-white hover:bg-[#1e68a8] focus-visible:outline-4 focus-visible:outline-[#ffd03f]">
                            {{ __('Choose') }}
                        </button>
                    </form>
                </div>
            </li>
        @empty
            <li class="col-span-full text-lg">{{ __('No character is available yet.') }}</li>
        @endforelse
    </ul>
</x-layouts::arena>
