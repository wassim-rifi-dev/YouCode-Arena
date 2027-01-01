<x-layouts::admin :title="__('Users')">
    <form method="GET" action="{{ route('admin.users') }}" role="search" class="flex flex-wrap items-center gap-2">
        <input
            type="search"
            name="search"
            value="{{ $search }}"
            placeholder="{{ __('Search by name') }}"
            aria-label="{{ __('Search by name') }}"
            class="min-h-11 w-full max-w-sm border-2 border-[#0d2343] bg-white px-3 focus-visible:outline-4 focus-visible:outline-[#ffd03f]"
        >
        <button type="submit" class="min-h-11 cursor-pointer bg-[#0d2343] px-5 font-bold text-white hover:bg-[#1e68a8]">{{ __('Search') }}</button>

        @if ($search !== '')
            <a href="{{ route('admin.users') }}" class="px-2 font-semibold underline underline-offset-4">{{ __('Clear') }}</a>
        @endif
    </form>

    <x-admin.users-table :users="$users" />

    {{ $users->links() }}
</x-layouts::admin>
