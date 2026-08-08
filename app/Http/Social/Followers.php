<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\ListFollowers;
use App\Http\Requests\IndexConnectionsRequest;
use App\Http\Resources\ConnectionResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class Followers
{
    public function __invoke(IndexConnectionsRequest $request, User $user, ListFollowers $listFollowers): AnonymousResourceCollection
    {
        /** @var User $viewer */
        $viewer = $request->user();

        return ConnectionResource::collection(
            $listFollowers($viewer, $user, $request->integer('limit', 80)),
        );
    }
}
