<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Models\ContentReport;
use App\Models\User;

final class CreateReport
{
    /**
     * @param  array{reason: string, reported_user_id?: string|null, analysis_id?: string|null, comment_id?: string|null}  $data
     */
    public function __invoke(User $reporter, array $data): ContentReport
    {
        return ContentReport::query()->create([
            'reporter_id' => $reporter->id,
            'reported_user_id' => $data['reported_user_id'] ?? null,
            'analysis_id' => $data['analysis_id'] ?? null,
            'comment_id' => $data['comment_id'] ?? null,
            'reason' => $data['reason'],
        ]);
    }
}
