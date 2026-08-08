<?php

declare(strict_types=1);

namespace App\Http\Users;

use App\Domain\Profile\Actions\FindVisibleProfile;
use App\Http\Resources\ProfileResource;
use App\Models\User;
use Illuminate\Http\Request;

final class Show
{
    public function __invoke(Request $request, string $username, FindVisibleProfile $findVisibleProfile): ProfileResource
    {
        /** @var User $viewer */
        $viewer = $request->user();

        return ProfileResource::make($findVisibleProfile($username, $viewer));
    }
}
