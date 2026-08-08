<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\ListFollowing;
use App\Http\Requests\IndexConnectionsRequest;
use App\Http\Resources\ConnectionResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class Following
{
    public function __invoke(IndexConnectionsRequest $request, User $user, ListFollowing $listFollowing): AnonymousResourceCollection
    {
        /** @var User $viewer */
        $viewer = $request->user();

        return ConnectionResource::collection(
            $listFollowing($viewer, $user, $request->integer('limit', 80)),
        );
    }
}
