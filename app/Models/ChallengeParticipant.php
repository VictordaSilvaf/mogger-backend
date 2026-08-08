<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\ChallengeParticipantFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $id
 * @property-read string $challenge_id
 * @property-read string $user_id
 * @property-read CarbonInterface $joined_at
 */
final class ChallengeParticipant extends Model
{
    /** @use HasFactory<ChallengeParticipantFactory> */
    use HasFactory;

    use HasUuids;

    public const UPDATED_AT = null;

    public const CREATED_AT = 'joined_at';

    /**
     * @return BelongsTo<Challenge, $this>
     */
    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'id' => 'string',
            'challenge_id' => 'string',
            'user_id' => 'string',
            'joined_at' => 'datetime',
        ];
    }
}
