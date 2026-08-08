<?php

declare(strict_types=1);

namespace App\Domain\Profile\Actions;

use App\Domain\Social\Actions\ViewerIsBlocked;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

final class SearchPublicProfiles
{
    public function __construct(private ViewerIsBlocked $viewerIsBlocked) {}

    /**
     * @return Collection<int, Profile>
     */
    public function __invoke(string $query, int $limit = 30, ?User $viewer = null): Collection
    {
        $term = '%'.addcslashes($query, '%_\\').'%';
        $limit = min(max($limit, 1), 30);

        $profiles = Profile::query()
            ->where('is_public_profile', true)
            ->where(function (Builder $builder) use ($term): void {
                $builder
                    ->whereLike('username', $term)
                    ->orWhereLike('display_name', $term);
            });

        if ($viewer !== null) {
            $blockedIds = $this->viewerIsBlocked->blockedUserIds($viewer);

            if ($blockedIds !== []) {
                $profiles->whereNotIn('user_id', $blockedIds);
            }
        }

        return $profiles
            ->latest()
            ->limit($limit)
            ->get();
    }
}
