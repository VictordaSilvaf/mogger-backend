<?php

declare(strict_types=1);

namespace App\Domain\Profile\Actions;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class FindVisibleProfile
{
    public function __invoke(string $username, ?User $viewer): Profile
    {
        $profile = Profile::query()
            ->where('username_normalized', mb_strtolower($username))
            ->first();

        if ($profile === null || Gate::forUser($viewer)->denies('view', $profile)) {
            throw new NotFoundHttpException;
        }

        return $profile;
    }
}
