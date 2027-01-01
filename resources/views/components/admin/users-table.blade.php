@props(['users'])

<div class="overflow-x-auto border-2 border-[#0d2343] bg-white">
    <table class="w-full text-start whitespace-nowrap">
        <thead class="bg-[#0d2343] text-sm text-white">
            <tr>
                @foreach ([__('User'), 'Discord ID', __('Character'), __('Language'), __('Points'), __('Wins'), __('Streak'), __('Role')] as $heading)
                    <th scope="col" class="px-4 py-3 text-start font-semibold">{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-[#dbe3ec]">
            @forelse ($users as $user)
                <tr class="cursor-pointer hover:bg-[#f5f8fc]" onclick="document.getElementById('user-{{ $user->id }}').showModal()">
                    <th scope="row" class="px-4 py-3 text-start font-semibold">
                        <button type="button" class="flex cursor-pointer items-center gap-3 font-semibold focus-visible:outline-4 focus-visible:outline-[#ffd03f]" aria-haspopup="dialog">
                            @if ($user->avatar)
                                <img src="{{ $user->avatar }}" alt="" class="size-9 object-cover">
                            @else
                                <span class="flex size-9 items-center justify-center bg-[#1e68a8] font-bold text-white" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</span>
                            @endif
                            {{ $user->name }}
                        </button>
                    </th>
                    <td class="px-4 py-3 text-sm text-zinc-500" dir="ltr">{{ $user->discord_id }}</td>
                    <td class="px-4 py-3">{{ $user->userCharacter?->character->name ?? '—' }}</td>
                    <td class="px-4 py-3 uppercase">{{ $user->locale }}</td>
                    <td class="px-4 py-3 font-bold">{{ $user->points }}</td>
                    <td class="px-4 py-3">{{ $user->wins }}</td>
                    <td class="px-4 py-3">{{ $user->streak }}</td>
                    <td class="px-4 py-3">
                        <span @class(['px-2 py-1 text-sm font-semibold', 'bg-[#ffd03f]' => $user->is_admin, 'bg-[#eef1f6]' => ! $user->is_admin])>
                            {{ $user->is_admin ? __('Admin') : __('Player') }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-6 text-center">{{ __('No user found.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@foreach ($users as $user)
    <x-admin.user-character-dialog :user="$user" />
@endforeach
