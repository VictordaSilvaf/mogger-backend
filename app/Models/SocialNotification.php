<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SocialNotificationType;
use Carbon\CarbonInterface;
use Database\Factories\SocialNotificationFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $id
 * @property-read string $recipient_id
 * @property-read string $actor_id
 * @property-read SocialNotificationType $type
 * @property-read string|null $analysis_id
 * @property-read string|null $comment_id
 * @property-read CarbonInterface|null $read_at
 * @property-read CarbonInterface $created_at
 * @property-read User $recipient
 * @property-read User $actor
 */
final class SocialNotification extends Model
{
    /** @use HasFactory<SocialNotificationFactory> */
    use HasFactory;

    use HasUuids;

    public const UPDATED_AT = null;

    /**
     * @return BelongsTo<User, $this>
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /**
     * @return BelongsTo<VideoAnalysis, $this>
     */
    public function analysis(): BelongsTo
    {
        return $this->belongsTo(VideoAnalysis::class, 'analysis_id');
    }

    /**
     * @return BelongsTo<PostComment, $this>
     */
    public function comment(): BelongsTo
    {
        return $this->belongsTo(PostComment::class, 'comment_id');
    }

    /**
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'id' => 'string',
            'recipient_id' => 'string',
            'actor_id' => 'string',
            'type' => SocialNotificationType::class,
            'analysis_id' => 'string',
            'comment_id' => 'string',
            'read_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }
}
