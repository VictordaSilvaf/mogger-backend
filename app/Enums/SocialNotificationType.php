<?php

declare(strict_types=1);

namespace App\Enums;

enum SocialNotificationType: string
{
    case Follow = 'follow';
    case PostLike = 'post_like';
    case Comment = 'comment';
    case CommentLike = 'comment_like';
    case Duel = 'duel';
    case DuelEnded = 'duel_ended';
}
