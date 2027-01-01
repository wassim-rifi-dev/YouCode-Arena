<?php

namespace Database\Seeders;

use App\Models\Character;
use Illuminate\Database\Seeder;

class CharacterSeeder extends Seeder
{
    /**
     * Seed the playable characters.
     */
    public function run(): void
    {
        $characters = [
            ['id' => '1', 'name' => 'Foudre', 'health' => 100, 'power' => 24, 'defense' => 1],
            ['id' => '2', 'name' => 'Forgeron', 'health' => 100, 'power' => 23, 'defense' => 2],
            ['id' => '3', 'name' => 'Ninja', 'health' => 100, 'power' => 22, 'defense' => 3],
            ['id' => '4', 'name' => 'Flèche', 'health' => 100, 'power' => 21, 'defense' => 4],
            ['id' => '5', 'name' => 'Ombre', 'health' => 100, 'power' => 20, 'defense' => 5],
            ['id' => '6', 'name' => 'Sage', 'health' => 100, 'power' => 19, 'defense' => 6],
            ['id' => '7', 'name' => 'Miroir', 'health' => 100, 'power' => 18, 'defense' => 7],
            ['id' => '8', 'name' => 'Gardien', 'health' => 100, 'power' => 17, 'defense' => 8],
        ];

        Character::query()->upsert($characters, uniqueBy: ['id'], update: ['name', 'health', 'power', 'defense']);
    }
}
