<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domain\Challenge\Actions\ViewerCanSeeChallenge;
use App\Enums\ChallengeStatus;
use App\Models\Challenge;
use App\Models\User;

final class ChallengePolicy
{
    public function __construct(private ViewerCanSeeChallenge $viewerCanSeeChallenge) {}

    public function view(User $user, Challenge $challenge): bool
    {
        return ($this->viewerCanSeeChallenge)($user, $challenge);
    }

    public function join(User $user, Challenge $challenge): bool
    {
        return $this->view($user, $challenge) && $challenge->status === ChallengeStatus::Active;
    }
}
