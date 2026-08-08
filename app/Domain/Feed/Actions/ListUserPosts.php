<?php

declare(strict_types=1);

namespace App\Domain\Feed\Actions;

use App\Domain\Social\Actions\ViewerIsBlocked;
use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Contracts\Pagination\CursorPaginator;

final class ListUserPosts
{
    public function __construct(private ViewerIsBlocked $viewerIsBlocked) {}

    /**
     * @return CursorPaginator<int, VideoAnalysis>
     */
    public function __invoke(User $viewer, User $target, int $limit = 20): CursorPaginator
    {
        abort_if(($this->viewerIsBlocked)($viewer, $target->id), 404);

        $limit = min(max($limit, 1), 50);

        $query = VideoAnalysis::query()
            ->with('result')
            ->where('user_id', $target->id)
            ->where('visibility', ProfileVisibility::Public);

        if ($viewer->id === $target->id) {
            $query->whereIn('status', [
                VideoAnalysisStatus::Queued,
                VideoAnalysisStatus::Processing,
                VideoAnalysisStatus::Completed,
                VideoAnalysisStatus::Failed,
            ])->latest('created_at');
        } else {
            $query->where('status', VideoAnalysisStatus::Completed)
                ->whereNotNull('posted_at')
                ->orderByDesc('posted_at')
                ->orderByDesc('id');
        }

        return $query->cursorPaginate($limit);
    }
}
