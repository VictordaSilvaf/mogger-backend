<?php

declare(strict_types=1);

namespace App\Domain\Challenge\Actions;

use App\Domain\Social\Actions\ViewerIsBlocked;
use App\Enums\ChallengeStatus;
use App\Models\Challenge;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

final class ListChallenges
{
    public function __construct(private ViewerIsBlocked $viewerIsBlocked) {}

    /**
     * @return Collection<int, Challenge>
     */
    public function __invoke(User $viewer): Collection
    {
        $blockedIds = $this->viewerIsBlocked->blockedUserIds($viewer);

        return Challenge::query()
            ->whereIn('status', [ChallengeStatus::Active, ChallengeStatus::Ended])
            ->when($blockedIds !== [], function ($query) use ($blockedIds): void {
                $query->where(function ($query) use ($blockedIds): void {
                    $query->whereNull('created_by')
                        ->orWhereNotIn('created_by', $blockedIds);
                })->where(function ($query) use ($blockedIds): void {
                    $query->whereNull('opponent_user_id')
                        ->orWhereNotIn('opponent_user_id', $blockedIds);
                });
            })
            ->orderBy('ends_at')
            ->get();
    }
}
