<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ChallengeStatus;
use App\Enums\ChallengeType;
use Carbon\CarbonInterface;
use Database\Factories\ChallengeFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read string $id
 * @property-read ChallengeType $type
 * @property-read ChallengeStatus $status
 * @property-read array<string, mixed> $title
 * @property-read array<string, mixed> $description
 * @property-read array<string, mixed> $rules
 * @property-read int $reward_xp
 * @property-read CarbonInterface|null $starts_at
 * @property-read CarbonInterface|null $ends_at
 * @property-read string|null $created_by
 * @property-read string|null $opponent_analysis_id
 * @property-read string|null $opponent_user_id
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 */
final class Challenge extends Model
{
    /** @use HasFactory<ChallengeFactory> */
    use HasFactory;

    use HasUuids;

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function opponent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'opponent_user_id');
    }

    /**
     * @return BelongsTo<VideoAnalysis, $this>
     */
    public function opponentAnalysis(): BelongsTo
    {
        return $this->belongsTo(VideoAnalysis::class, 'opponent_analysis_id');
    }

    /**
     * @return HasMany<ChallengeParticipant, $this>
     */
    public function participants(): HasMany
    {
        return $this->hasMany(ChallengeParticipant::class);
    }

    /**
     * @return HasMany<ChallengeEntry, $this>
     */
    public function entries(): HasMany
    {
        return $this->hasMany(ChallengeEntry::class);
    }

    /**
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'id' => 'string',
            'type' => ChallengeType::class,
            'status' => ChallengeStatus::class,
            'title' => 'array',
            'description' => 'array',
            'rules' => 'array',
            'reward_xp' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'created_by' => 'string',
            'opponent_analysis_id' => 'string',
            'opponent_user_id' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
