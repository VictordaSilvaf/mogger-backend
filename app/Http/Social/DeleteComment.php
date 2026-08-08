<?php

declare(strict_types=1);

namespace App\Http\Social;

use App\Domain\Social\Actions\DeleteComment as DeleteCommentAction;
use App\Models\PostComment;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class DeleteComment
{
    public function __invoke(PostComment $comment, DeleteCommentAction $deleteComment): Response
    {
        Gate::authorize('delete', $comment);

        $deleteComment($comment);

        return response()->noContent();
    }
}
