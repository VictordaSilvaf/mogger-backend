<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AuraTier;
use Carbon\CarbonInterface;
use Database\Factories\ChallengeEntryFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $id
 * @property-read string $challenge_id
 * @property-read string $user_id
 * @property-read string $analysis_id
 * @property-read int $score
 * @property-read AuraTier|null $tier_id
 * @property-read CarbonInterface $created_at
 */
final class ChallengeEntry extends Model
{
    /** @use HasFactory<ChallengeEntryFactory> */
    use HasFactory;

    use HasUuids;

    public const UPDATED_AT = null;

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
     * @return BelongsTo<VideoAnalysis, $this>
     */
    public function analysis(): BelongsTo
    {
        return $this->belongsTo(VideoAnalysis::class, 'analysis_id');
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
            'analysis_id' => 'string',
            'score' => 'integer',
            'tier_id' => AuraTier::class,
            'created_at' => 'datetime',
        ];
    }
}
