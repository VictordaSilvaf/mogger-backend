<?php

declare(strict_types=1);

namespace App\Domain\Social\Actions;

use App\Domain\Social\Events\UserBlocked;
use App\Models\User;
use App\Models\UserBlock;
use Illuminate\Http\Exceptions\HttpResponseException;

final class BlockUser
{
    public function __invoke(User $blocker, User $target): UserBlock
    {
        if ($blocker->id === $target->id) {
            throw new HttpResponseException(response()->json([
                'message' => 'You cannot block yourself.',
                'code' => 'cannot_block_self',
            ], 422));
        }

        $block = UserBlock::query()->firstOrCreate([
            'blocker_id' => $blocker->id,
            'blocked_id' => $target->id,
        ]);

        if ($block->wasRecentlyCreated) {
            UserBlocked::dispatch($blocker, $target);
        }

        return $block;
    }
}
