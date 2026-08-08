<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AuraTier;
use Carbon\CarbonInterface;
use Database\Factories\VideoAnalysisResultFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $id
 * @property-read string $analysis_id
 * @property-read AuraTier $tier_id
 * @property-read int $score
 * @property-read array<string, mixed> $metrics
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 * @property-read VideoAnalysis $analysis
 */
final class VideoAnalysisResult extends Model
{
    /** @use HasFactory<VideoAnalysisResultFactory> */
    use HasFactory;

    use HasUuids;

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
            'analysis_id' => 'string',
            'tier_id' => AuraTier::class,
            'score' => 'integer',
            'metrics' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
