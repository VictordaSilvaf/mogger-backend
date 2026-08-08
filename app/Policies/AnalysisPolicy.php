<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Models\User;
use App\Models\VideoAnalysis;

final class AnalysisPolicy
{
    public function view(User $user, VideoAnalysis $analysis): bool
    {
        if ($user->id === $analysis->user_id) {
            return true;
        }

        return $analysis->visibility === ProfileVisibility::Public
            && $analysis->status === VideoAnalysisStatus::Completed;
    }

    public function update(User $user, VideoAnalysis $analysis): bool
    {
        return $user->id === $analysis->user_id;
    }
}
