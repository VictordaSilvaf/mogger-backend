<?php

declare(strict_types=1);

namespace App\Domain\Profile\Actions;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

final class SearchPublicProfiles
{
    /**
     * @return Collection<int, Profile>
     */
    public function __invoke(string $query, int $limit = 30): Collection
    {
        $term = '%'.addcslashes($query, '%_\\').'%';
        $limit = min(max($limit, 1), 30);

        return Profile::query()
            ->where('is_public_profile', true)
            ->where(function (Builder $builder) use ($term): void {
                $builder
                    ->whereLike('username', $term)
                    ->orWhereLike('display_name', $term);
            })
            ->latest()
            ->limit($limit)
            ->get();
    }
}
