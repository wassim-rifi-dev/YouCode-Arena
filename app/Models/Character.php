<?php

namespace App\Models;

use Database\Factories\CharacterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $name
 * @property string $power
 * @property int $health
 * @property int $defense
 */
#[Fillable(['id', 'name', 'power', 'health', 'defense'])]
class Character extends Model
{
    /** @use HasFactory<CharacterFactory> */
    use HasFactory;

    public $incrementing = false;

    public $timestamps = false;

    protected $keyType = 'string';

    /**
     * @return HasMany<UserCharacter, $this>
     */
    public function userCharacters(): HasMany
    {
        return $this->hasMany(UserCharacter::class);
    }
}
