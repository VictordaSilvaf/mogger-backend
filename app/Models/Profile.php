<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AuraTier;
use App\Enums\ProfileVisibility;
use App\Enums\SubscriptionTier;
use Carbon\CarbonInterface;
use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $id
 * @property-read string $user_id
 * @property-read string $username
 * @property-read string $username_normalized
 * @property-read string|null $display_name
 * @property-read string|null $bio
 * @property-read ProfileVisibility $default_visibility
 * @property-read bool $is_public_profile
 * @property-read string|null $avatar_path
 * @property-read string|null $banner_path
 * @property-read int $xp
 * @property-read int $level
 * @property-read AuraTier $aura_tier
 * @property-read int $total_aura
 * @property-read int $measurements
 * @property-read AuraTier|null $best_tier_id
 * @property-read int $streak_days
 * @property-read CarbonInterface|null $last_measure_date
 * @property-read SubscriptionTier $subscription_tier
 * @property-read CarbonInterface|null $subscription_expires_at
 * @property-read string|null $revenuecat_app_user_id
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 * @property-read User $user
 */
#[Hidden([
    'username_normalized',
])]
final class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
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
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'id' => 'string',
            'user_id' => 'string',
            'username' => 'string',
            'username_normalized' => 'string',
            'display_name' => 'string',
            'bio' => 'string',
            'default_visibility' => ProfileVisibility::class,
            'is_public_profile' => 'boolean',
            'avatar_path' => 'string',
            'banner_path' => 'string',
            'xp' => 'integer',
            'level' => 'integer',
            'aura_tier' => AuraTier::class,
            'total_aura' => 'integer',
            'measurements' => 'integer',
            'best_tier_id' => AuraTier::class,
            'streak_days' => 'integer',
            'last_measure_date' => 'date',
            'subscription_tier' => SubscriptionTier::class,
            'subscription_expires_at' => 'datetime',
            'revenuecat_app_user_id' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
