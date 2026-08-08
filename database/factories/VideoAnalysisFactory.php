<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Enums\VideoSource;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VideoAnalysis>
 */
final class VideoAnalysisFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status' => VideoAnalysisStatus::PendingUpload,
            'source' => VideoSource::Camera,
            'storage_key' => null,
            'content_type' => 'video/mp4',
            'duration_ms' => 8_000,
            'file_size_bytes' => 2_048_000,
            'error_message' => null,
            'visibility' => ProfileVisibility::Private,
            'posted_at' => null,
            'challenge_id' => null,
            'priority' => 0,
            'title' => null,
            'thumbnail_sm_path' => null,
            'thumbnail_md_path' => null,
            'thumbnail_lg_path' => null,
            'completed_at' => null,
            'like_count' => 0,
            'comment_count' => 0,
        ];
    }

    public function queued(): self
    {
        return $this->state(fn (array $attributes): array => [
            'status' => VideoAnalysisStatus::Queued,
            'storage_key' => $this->storageKey($attributes, 'queued'),
        ]);
    }

    public function processing(): self
    {
        return $this->state(fn (array $attributes): array => [
            'status' => VideoAnalysisStatus::Processing,
            'storage_key' => $this->storageKey($attributes, 'processing'),
        ]);
    }

    public function completed(): self
    {
        return $this->state(fn (array $attributes): array => [
            'status' => VideoAnalysisStatus::Completed,
            'storage_key' => $this->storageKey($attributes, 'completed'),
            'completed_at' => now(),
            'posted_at' => ($attributes['visibility'] ?? ProfileVisibility::Private) === ProfileVisibility::Public
                ? now()
                : null,
        ]);
    }

    public function failed(): self
    {
        return $this->state(fn (array $attributes): array => [
            'status' => VideoAnalysisStatus::Failed,
            'error_message' => 'stub failed',
        ]);
    }

    public function public(): self
    {
        return $this->state(fn (array $attributes): array => [
            'visibility' => ProfileVisibility::Public,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function storageKey(array $attributes, string $suffix): string
    {
        $userId = $attributes['user_id'] ?? fake()->uuid();
        $userId = is_string($userId) ? $userId : fake()->uuid();

        return "videos/{$userId}/{$suffix}.mp4";
    }
}
