@php
    // Static sample data until the admin area is wired to the database.
    $users = [
        ['name' => 'Admin', 'discord_id' => '1588602910315520206', 'character' => null, 'locale' => 'fr', 'points' => 0, 'wins' => 0, 'streak' => 0, 'is_admin' => true],
        ['name' => 'Yassine', 'discord_id' => '900000000000000001', 'character' => 'Foudre', 'locale' => 'fr', 'points' => 340, 'wins' => 12, 'streak' => 4, 'is_admin' => false],
        ['name' => 'Salma', 'discord_id' => '900000000000000002', 'character' => 'Sage', 'locale' => 'ar', 'points' => 295, 'wins' => 10, 'streak' => 2, 'is_admin' => false],
        ['name' => 'Mehdi', 'discord_id' => '900000000000000003', 'character' => 'Ninja', 'locale' => 'en', 'points' => 210, 'wins' => 7, 'streak' => 0, 'is_admin' => false],
        ['name' => 'Imane', 'discord_id' => '900000000000000004', 'character' => 'Gardien', 'locale' => 'fr', 'points' => 180, 'wins' => 6, 'streak' => 1, 'is_admin' => false],
    ];
@endphp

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
            @foreach ($users as $user)
                <tr class="hover:bg-[#f5f8fc]">
                    <th scope="row" class="px-4 py-3 text-start font-semibold">
                        <span class="flex items-center gap-3">
                            <span class="flex size-9 items-center justify-center bg-[#1e68a8] font-bold text-white" aria-hidden="true">{{ mb_substr($user['name'], 0, 1) }}</span>
                            {{ $user['name'] }}
                        </span>
                    </th>
                    <td class="px-4 py-3 text-sm text-zinc-500" dir="ltr">{{ $user['discord_id'] }}</td>
                    <td class="px-4 py-3">{{ $user['character'] ?? '—' }}</td>
                    <td class="px-4 py-3 uppercase">{{ $user['locale'] }}</td>
                    <td class="px-4 py-3 font-bold">{{ $user['points'] }}</td>
                    <td class="px-4 py-3">{{ $user['wins'] }}</td>
                    <td class="px-4 py-3">{{ $user['streak'] }}</td>
                    <td class="px-4 py-3">
                        <span @class(['px-2 py-1 text-sm font-semibold', 'bg-[#ffd03f]' => $user['is_admin'], 'bg-[#eef1f6]' => ! $user['is_admin']])>
                            {{ $user['is_admin'] ? __('Admin') : __('Player') }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
