<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the administrator, identified by their Discord account.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['discord_id' => '1588602910315520206']);

        $admin->forceFill([
            'discord_id' => '1588602910315520206',
            'name' => $admin->name ?? 'Admin',
            'is_admin' => true,
        ])->save();
    }
}
