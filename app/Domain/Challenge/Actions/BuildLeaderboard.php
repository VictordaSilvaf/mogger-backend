<?php

declare(strict_types=1);

namespace App\Domain\Challenge\Actions;

use App\Models\Challenge;
use App\Models\ChallengeEntry;
use Illuminate\Support\Collection;

final class BuildLeaderboard
{
    /**
     * @return Collection<int, ChallengeEntry>
     */
    public function __invoke(Challenge $challenge, int $limit = 20): Collection
    {
        return ChallengeEntry::query()
            ->where('challenge_id', $challenge->id)
            ->with([
                'user.profile',
                'analysis',
            ])
            ->orderByDesc('score')
            ->orderBy('created_at')
            ->limit($limit)
            ->get();
    }
}
