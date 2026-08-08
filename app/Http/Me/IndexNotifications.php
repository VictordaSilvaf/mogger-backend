<?php

declare(strict_types=1);

namespace App\Http\Me;

use App\Domain\Social\Actions\ListNotifications;
use App\Http\Requests\IndexNotificationsRequest;
use App\Http\Resources\SocialNotificationResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class IndexNotifications
{
    public function __invoke(IndexNotificationsRequest $request, ListNotifications $listNotifications): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = $request->user();

        return SocialNotificationResource::collection(
            $listNotifications($user, $request->integer('limit', 20)),
        );
    }
}
