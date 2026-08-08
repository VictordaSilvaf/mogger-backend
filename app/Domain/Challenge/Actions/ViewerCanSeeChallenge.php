<?php

declare(strict_types=1);

namespace App\Domain\Challenge\Actions;

use App\Domain\Social\Actions\ViewerIsBlocked;
use App\Enums\ChallengeStatus;
use App\Models\Challenge;
use App\Models\User;

final class ViewerCanSeeChallenge
{
    public function __construct(private ViewerIsBlocked $viewerIsBlocked) {}

    public function __invoke(User $viewer, Challenge $challenge): bool
    {
        $isListed = in_array($challenge->status, [ChallengeStatus::Active, ChallengeStatus::Ended], true);
        $isOwner = $challenge->created_by === $viewer->id;

        if (! $isListed && ! $isOwner) {
            return false;
        }

        if ($challenge->created_by !== null && ($this->viewerIsBlocked)($viewer, $challenge->created_by)) {
            return false;
        }

        if ($challenge->opponent_user_id !== null && ($this->viewerIsBlocked)($viewer, $challenge->opponent_user_id)) {
            return false;
        }

        return true;
    }
}
