<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\AppVersionPolicyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property-read string $min_version
 * @property-read string $latest_version
 * @property-read bool $force_update
 * @property-read string|null $message
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 */
final class AppVersionPolicy extends Model
{
    /** @use HasFactory<AppVersionPolicyFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'id' => 'integer',
            'min_version' => 'string',
            'latest_version' => 'string',
            'force_update' => 'boolean',
            'message' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
