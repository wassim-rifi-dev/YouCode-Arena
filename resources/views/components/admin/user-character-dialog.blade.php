@props(['user'])

@php
    $owned = $user->userCharacter;
@endphp

<dialog
    id="user-{{ $user->id }}"
    aria-labelledby="user-{{ $user->id }}-title"
    class="m-auto w-[min(26rem,calc(100%-2rem))] border-2 border-[#0d2343] bg-white text-[#0d2343] backdrop:bg-black/60"
    onclick="if (event.target === this) this.close()"
>
    <div class="flex items-center justify-between gap-4 border-b-[6px] border-[#ffd03f] bg-[#0d2343] p-4 text-white">
        <h2 id="user-{{ $user->id }}-title" class="font-arena-display text-3xl leading-none font-extrabold">{{ $user->name }}</h2>

        <form method="dialog">
            <button type="submit" class="flex size-11 cursor-pointer items-center justify-center text-2xl hover:bg-white/10" aria-label="{{ __('Close') }}">&times;</button>
        </form>
    </div>

    @if ($owned)
        <div class="flex flex-col items-center gap-1 bg-[#cde3f7] p-4">
            <img src="{{ asset('images/characters/'.Str::slug($owned->character->name).'.webp') }}" alt="{{ $owned->character->name }}" class="h-44 w-auto object-contain">
            <p class="font-arena-display text-3xl font-extrabold">{{ $owned->character->name }}</p>
        </div>

        <dl class="grid grid-cols-2 gap-px bg-[#dbe3ec]">
            @foreach ([
                __('Level') => $owned->level,
                __('XP') => $owned->xp,
                __('Health') => $owned->health,
                __('Strength') => $owned->power,
                __('Defense') => $owned->defense,
                __('Armor') => $owned->armor,
                __('Potion') => $owned->potion,
                __('Free points') => $owned->free_points,
                __('Chosen on') => $owned->created_at?->format('d/m/Y H:i') ?? '—',
                __('Updated on') => $owned->updated_at?->format('d/m/Y H:i') ?? '—',
            ] as $label => $value)
                <div class="bg-white px-4 py-2">
                    <dt class="text-sm text-zinc-500">{{ $label }}</dt>
                    <dd class="text-lg font-bold">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    @else
        <p class="p-6 text-center">{{ __('This user has not chosen a character yet.') }}</p>
    @endif
</dialog>
