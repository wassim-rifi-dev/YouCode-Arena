<x-layouts::admin :title="__('Users')">
    <x-admin.users-table :users="$users" />

    {{ $users->links() }}
</x-layouts::admin>
