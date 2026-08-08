<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PostComment;
use App\Models\User;

final class PostCommentPolicy
{
    public function view(User $user, PostComment $comment): bool
    {
        return $user->can('view', $comment->analysis);
    }

    public function delete(User $user, PostComment $comment): bool
    {
        return $user->id === $comment->user_id;
    }
}
