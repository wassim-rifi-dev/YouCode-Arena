<x-layouts::admin :title="__('Dashboard')">
    <dl class="grid gap-4 sm:grid-cols-3">
        @foreach ([__('Users') => $userCount, __('With a character') => $withCharacterCount, __('Admins') => $adminCount] as $label => $value)
            <div class="border-2 border-[#0d2343] border-t-[6px] border-t-[#ffd03f] bg-white p-4">
                <dt class="font-semibold">{{ $label }}</dt>
                <dd class="font-arena-display text-5xl font-extrabold">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <x-admin.users-table :users="$latestUsers" />
</x-layouts::admin>
