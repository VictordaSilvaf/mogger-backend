<?php

declare(strict_types=1);

namespace App\Domain\Challenge\Events;

use App\Models\Challenge;
use App\Models\User;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class DuelCreated implements ShouldDispatchAfterCommit
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public Challenge $challenge, public User $creator, public User $opponent) {}
}
