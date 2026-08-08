<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\VideoAnalysisEventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property-read string $analysis_id
 * @property-read string $step
 * @property-read array<string, mixed> $detail
 * @property-read CarbonInterface $created_at
 * @property-read VideoAnalysis $analysis
 */
final class VideoAnalysisEvent extends Model
{
    /** @use HasFactory<VideoAnalysisEventFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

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
            'id' => 'integer',
            'analysis_id' => 'string',
            'step' => 'string',
            'detail' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
