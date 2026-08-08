<?php

declare(strict_types=1);

namespace App\Http\Profile;

use App\Http\Resources\ProfileResource;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ShowOwn
{
    public function __invoke(Request $request): ProfileResource
    {
        /** @var User $user */
        $user = $request->user();
        $profile = $user->profile;

        if ($profile === null) {
            throw new NotFoundHttpException;
        }

        return ProfileResource::make($profile);
    }
}
