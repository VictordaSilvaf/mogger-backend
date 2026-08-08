<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\UserBlockFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $blocker_id
 * @property-read string $blocked_id
 * @property-read CarbonInterface $created_at
 * @property-read User $blocker
 * @property-read User $blocked
 */
final class UserBlock extends Model
{
    /** @use HasFactory<UserBlockFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

    public $incrementing = false;

    /**
     * @return BelongsTo<User, $this>
     */
    public function blocker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocker_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function blocked(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocked_id');
    }

    /**
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'blocker_id' => 'string',
            'blocked_id' => 'string',
            'created_at' => 'datetime',
        ];
    }
}
