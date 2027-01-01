<?php

namespace App\Models;

use Database\Factories\UserCharacterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $character_id
 * @property int $power
 * @property int $health
 * @property int $defense
 * @property int $level
 * @property int $xp
 * @property int $free_points
 * @property int $armor
 * @property int $potion
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['character_id', 'power', 'health', 'defense', 'level', 'xp', 'free_points', 'armor', 'potion'])]
class UserCharacter extends Model
{
    /** @use HasFactory<UserCharacterFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Character, $this>
     */
    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }
}
