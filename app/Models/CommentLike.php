<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\CommentLikeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $comment_id
 * @property-read string $user_id
 * @property-read CarbonInterface $created_at
 * @property-read PostComment $comment
 * @property-read User $user
 */
final class CommentLike extends Model
{
    /** @use HasFactory<CommentLikeFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

    public $incrementing = false;

    /**
     * @return BelongsTo<PostComment, $this>
     */
    public function comment(): BelongsTo
    {
        return $this->belongsTo(PostComment::class, 'comment_id');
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
            'comment_id' => 'string',
            'user_id' => 'string',
            'created_at' => 'datetime',
        ];
    }
}
