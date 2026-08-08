<?php

declare(strict_types=1);

namespace App\Domain\Feed\Actions;

use App\Domain\Social\Actions\ViewerIsBlocked;
use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Models\Follow;
use App\Models\PostLike;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Contracts\Pagination\CursorPaginator;

final class BuildFeed
{
    public function __construct(private ViewerIsBlocked $viewerIsBlocked) {}

    /**
     * @return array{posts: CursorPaginator<int, VideoAnalysis>, liked_ids: list<string>}
     */
    public function __invoke(User $viewer, string $mode = 'all', int $limit = 20): array
    {
        $limit = min(max($limit, 1), 50);

        $query = VideoAnalysis::query()
            ->with(['result', 'user.profile'])
            ->where('visibility', ProfileVisibility::Public)
            ->where('status', VideoAnalysisStatus::Completed)
            ->whereNull('challenge_id')
            ->whereNotNull('posted_at');

        $blockedIds = $this->viewerIsBlocked->blockedUserIds($viewer);

        if ($blockedIds !== []) {
            $query->whereNotIn('user_id', $blockedIds);
        }

        if ($mode === 'following') {
            $followingIds = Follow::query()
                ->where('follower_id', $viewer->id)
                ->pluck('following_id');

            if ($followingIds->isEmpty()) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('user_id', $followingIds);
            }
        }

        $posts = $query->orderByDesc('posted_at')->orderByDesc('id')->cursorPaginate($limit);

        $analysisIds = [];

        foreach ($posts->items() as $post) {
            $analysisIds[] = $post->id;
        }

        return [
            'posts' => $posts,
            'liked_ids' => $this->likedIds($viewer, $analysisIds),
        ];
    }

    /**
     * @param  list<string>  $analysisIds
     * @return list<string>
     */
    public function likedIds(User $viewer, array $analysisIds): array
    {
        if ($analysisIds === []) {
            return [];
        }

        $ids = [];

        foreach (PostLike::query()
            ->where('user_id', $viewer->id)
            ->whereIn('analysis_id', $analysisIds)
            ->pluck('analysis_id') as $analysisId) {
            if (is_string($analysisId)) {
                $ids[] = $analysisId;
            }
        }

        return $ids;
    }
}
