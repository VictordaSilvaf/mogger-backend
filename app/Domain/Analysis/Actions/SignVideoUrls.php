<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Actions;

use App\Domain\Analysis\Contracts\SignsObjectStorage;
use App\Models\User;
use App\Models\VideoAnalysis;

final class SignVideoUrls
{
    public function __construct(private SignsObjectStorage $signsObjectStorage) {}

    /**
     * @param  list<string>  $analysisIds
     * @return array<string, string>
     */
    public function __invoke(User $user, array $analysisIds): array
    {
        $ids = array_values(array_unique($analysisIds));

        if ($ids === []) {
            return [];
        }

        $analyses = VideoAnalysis::query()
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        foreach ($ids as $id) {
            $analysis = $analyses->get($id);

            if ($analysis === null) {
                continue;
            }

            abort_unless($user->can('view', $analysis), 403);
        }

        $ttl = config('mogger.presign.get_ttl_seconds');
        $ttl = is_int($ttl) ? $ttl : 900;
        $expiresAt = now()->addSeconds($ttl);
        $urls = [];

        foreach ($ids as $id) {
            $analysis = $analyses->get($id);

            if (! $analysis instanceof VideoAnalysis || $analysis->storage_key === null) {
                continue;
            }

            $urls[$id] = $this->signsObjectStorage->temporaryUrl($analysis->storage_key, $expiresAt);
        }

        return $urls;
    }
}
