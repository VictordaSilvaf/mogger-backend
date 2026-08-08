<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\PostLikeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $analysis_id
 * @property-read string $user_id
 * @property-read CarbonInterface $created_at
 * @property-read VideoAnalysis $analysis
 * @property-read User $user
 */
final class PostLike extends Model
{
    /** @use HasFactory<PostLikeFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

    public $incrementing = false;

    /**
     * @return BelongsTo<VideoAnalysis, $this>
     */
    public function analysis(): BelongsTo
    {
        return $this->belongsTo(VideoAnalysis::class, 'analysis_id');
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
            'analysis_id' => 'string',
            'user_id' => 'string',
            'created_at' => 'datetime',
        ];
    }
}
