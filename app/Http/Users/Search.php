<?php

declare(strict_types=1);

namespace App\Http\Users;

use App\Domain\Profile\Actions\SearchPublicProfiles;
use App\Http\Requests\SearchUsersRequest;
use App\Http\Resources\ProfileResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class Search
{
    public function __invoke(SearchUsersRequest $request, SearchPublicProfiles $searchPublicProfiles): AnonymousResourceCollection
    {
        /** @var User $viewer */
        $viewer = $request->user();

        $profiles = $searchPublicProfiles(
            $request->string('q')->toString(),
            $request->integer('limit', 30),
            $viewer,
        );

        return ProfileResource::collection($profiles);
    }
}
