<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\UnblockUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class Unblock
{
    public function __invoke(Request $request, User $user, UnblockUser $unblockUser): Response
    {
        /** @var User $blocker */
        $blocker = $request->user();

        $unblockUser($blocker, $user);

        return response()->noContent();
    }
}
