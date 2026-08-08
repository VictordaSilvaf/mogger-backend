<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Enums\VideoSource;
use Carbon\CarbonInterface;
use Database\Factories\VideoAnalysisFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property-read string $id
 * @property-read string $user_id
 * @property-read VideoAnalysisStatus $status
 * @property-read VideoSource $source
 * @property-read string|null $storage_key
 * @property-read string|null $content_type
 * @property-read int|null $duration_ms
 * @property-read int|null $file_size_bytes
 * @property-read string|null $error_message
 * @property-read ProfileVisibility $visibility
 * @property-read CarbonInterface|null $posted_at
 * @property-read string|null $challenge_id
 * @property-read int $priority
 * @property-read string|null $title
 * @property-read string|null $thumbnail_sm_path
 * @property-read string|null $thumbnail_md_path
 * @property-read string|null $thumbnail_lg_path
 * @property-read CarbonInterface|null $completed_at
 * @property-read int $like_count
 * @property-read int $comment_count
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 * @property-read User $user
 * @property-read VideoAnalysisResult|null $result
 * @property-read Challenge|null $challenge
 */
final class VideoAnalysis extends Model
{
    /** @use HasFactory<VideoAnalysisFactory> */
    use HasFactory;

    use HasUuids;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasOne<VideoAnalysisResult, $this>
     */
    public function result(): HasOne
    {
        return $this->hasOne(VideoAnalysisResult::class, 'analysis_id');
    }

    /**
     * @return HasMany<VideoAnalysisEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(VideoAnalysisEvent::class, 'analysis_id')->latest();
    }

    /**
     * @return BelongsTo<Challenge, $this>
     */
    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }

    /**
     * @return HasMany<PostLike, $this>
     */
    public function likes(): HasMany
    {
        return $this->hasMany(PostLike::class, 'analysis_id');
    }

    /**
     * @return HasMany<PostComment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(PostComment::class, 'analysis_id');
    }

    /**
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'id' => 'string',
            'user_id' => 'string',
            'status' => VideoAnalysisStatus::class,
            'source' => VideoSource::class,
            'storage_key' => 'string',
            'content_type' => 'string',
            'duration_ms' => 'integer',
            'file_size_bytes' => 'integer',
            'error_message' => 'string',
            'visibility' => ProfileVisibility::class,
            'posted_at' => 'datetime',
            'challenge_id' => 'string',
            'priority' => 'integer',
            'title' => 'string',
            'thumbnail_sm_path' => 'string',
            'thumbnail_md_path' => 'string',
            'thumbnail_lg_path' => 'string',
            'completed_at' => 'datetime',
            'like_count' => 'integer',
            'comment_count' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
