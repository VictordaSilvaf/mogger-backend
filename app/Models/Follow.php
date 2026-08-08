<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\FollowFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $follower_id
 * @property-read string $following_id
 * @property-read CarbonInterface $created_at
 * @property-read User $follower
 * @property-read User $following
 */
final class Follow extends Model
{
    /** @use HasFactory<FollowFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

    public $incrementing = false;

    /**
     * @return BelongsTo<User, $this>
     */
    public function follower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function following(): BelongsTo
    {
        return $this->belongsTo(User::class, 'following_id');
    }

    /**
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'follower_id' => 'string',
            'following_id' => 'string',
            'created_at' => 'datetime',
        ];
    }
}
