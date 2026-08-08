<?php

declare(strict_types=1);

namespace App\Domain\Feed\Actions;

use App\Domain\Analysis\Contracts\SignsObjectStorage;
use App\Domain\Social\Actions\ViewerIsBlocked;
use App\Models\PostLike;
use App\Models\User;
use App\Models\VideoAnalysis;

final class ShowFeedPost
{
    public function __construct(
        private ViewerIsBlocked $viewerIsBlocked,
        private SignsObjectStorage $signsObjectStorage,
    ) {}

    /**
     * @return array{analysis: VideoAnalysis, liked_by_me: bool, video_url: string|null}
     */
    public function __invoke(User $viewer, VideoAnalysis $analysis): array
    {
        abort_if(($this->viewerIsBlocked)($viewer, $analysis->user_id), 404);

        $analysis->load(['result', 'user.profile']);

        $ttl = config('mogger.presign.get_ttl_seconds');
        $ttl = is_int($ttl) ? $ttl : 900;

        $videoUrl = $analysis->storage_key === null
            ? null
            : $this->signsObjectStorage->temporaryUrl($analysis->storage_key, now()->addSeconds($ttl));

        $likedByMe = PostLike::query()
            ->where('analysis_id', $analysis->id)
            ->where('user_id', $viewer->id)
            ->exists();

        return [
            'analysis' => $analysis,
            'liked_by_me' => $likedByMe,
            'video_url' => $videoUrl,
        ];
    }
}
