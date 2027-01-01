@php
    // Static content: choosing a character is not wired to the database yet.
    // Each stat with the value that fills its bar.
    $stats = [[__('Health'), 100], [__('Strength'), 30], [__('Defense'), 10]];

    $characters = [
        ['image' => 'gardien', 'name' => 'Gardien', 'color' => 'bg-[#cde3f7]', 'power' => __('Shield.'), 'description' => __('The next hit you take hurts half as much.'), 'values' => [100, 17, 8]],
        ['image' => 'fleche', 'name' => 'Flèche', 'color' => 'bg-[#d3eedd]', 'power' => __('Double strike.'), 'description' => __('Your next hit counts double.'), 'values' => [100, 21, 4]],
        ['image' => 'sage', 'name' => 'Sage', 'color' => 'bg-[#e6d7f4]', 'power' => __('50:50.'), 'description' => __('Removes two answers. Twice per duel.'), 'values' => [100, 19, 6]],
        ['image' => 'forgeron', 'name' => 'Forgeron', 'color' => 'bg-[#fbe3c4]', 'power' => __('Heal.'), 'description' => __('Restore 26 HP.'), 'values' => [100, 23, 2]],
        ['image' => 'ninja', 'name' => 'Ninja', 'color' => 'bg-[#d9dde8]', 'power' => __('Freeze.'), 'description' => __('Your opponent cannot answer this question.'), 'values' => [100, 22, 3]],
        ['image' => 'ombre', 'name' => 'Ombre', 'color' => 'bg-[#f3d3db]', 'power' => __('Drain.'), 'description' => __('Your next hit heals you by the same amount.'), 'values' => [100, 20, 5]],
        ['image' => 'miroir', 'name' => 'Miroir', 'color' => 'bg-[#eef1f6]', 'power' => __('Mirror.'), 'description' => __('Reflects 60% of the next hit you take.'), 'values' => [100, 18, 7]],
        ['image' => 'foudre', 'name' => 'Foudre', 'color' => 'bg-[#cdeef3]', 'power' => __('Lightning.'), 'description' => __('16 damage right away.'), 'values' => [100, 24, 1]],
    ];
@endphp

<x-layouts::arena :title="__('Choose your fighter')" main-class="w-full flex-1 px-4 py-6 sm:px-7">
    <h1 class="font-arena-display text-4xl leading-none font-extrabold sm:text-5xl">{{ __('Who will fight for you?') }}</h1>

    <p class="mt-4 text-lg sm:text-[19px]">{{ __('Everyone starts with 125 points. Only the split changes.') }}</p>

    <ul class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($characters as $character)
            <li class="group flex flex-col bg-white text-black">
                <div class="flex h-[174px] items-center justify-center {{ $character['color'] }}">
                    <img
                        src="{{ asset("images/characters/{$character['image']}.webp") }}"
                        alt=""
                        class="h-[166px] w-auto object-contain transition duration-200 ease-out group-hover:scale-110 motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                    >
                </div>

                <div class="flex flex-1 flex-col p-3.5">
                    <h2 class="font-arena-display text-[32px] leading-none font-extrabold">{{ $character['name'] }}</h2>

                    <p class="mt-2 min-h-10 text-[15px] leading-5">
                        <strong>{{ $character['power'] }}</strong> {{ $character['description'] }}
                    </p>

                    <dl class="mt-2 flex flex-col gap-0.5 text-sm">
                        @foreach ($stats as $index => [$stat, $maximum])
                            <div class="flex items-center gap-2">
                                <dt class="w-[72px] shrink-0">{{ $stat }}</dt>
                                <dd class="flex flex-1 items-center gap-4">
                                    <span class="h-2.5 flex-1 bg-[#dbe3ec]" aria-hidden="true">
                                        <span class="block h-full bg-[#1e68a8]" style="width: {{ $character['values'][$index] / $maximum * 100 }}%"></span>
                                    </span>
                                    <span class="w-7 text-end font-bold">{{ $character['values'][$index] }}</span>
                                </dd>
                            </div>
                        @endforeach
                    </dl>

                    <button type="button" class="mt-2.5 min-h-11 cursor-pointer bg-black text-lg font-bold text-white hover:bg-[#1e68a8] focus-visible:outline-4 focus-visible:outline-[#ffd03f]">
                        {{ __('Choose') }}
                    </button>
                </div>
            </li>
        @endforeach
    </ul>
</x-layouts::arena>
