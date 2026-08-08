<?php

declare(strict_types=1);

namespace App\Domain\Social\Events;

use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class PostLiked implements ShouldDispatchAfterCommit
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public User $actor, public VideoAnalysis $analysis) {}
}
