<?php

declare(strict_types=1);

namespace App\Http\Feed;

use App\Domain\Feed\Actions\ShowFeedPost;
use App\Http\Resources\FeedPostResource;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class ShowPost
{
    public function __invoke(Request $request, VideoAnalysis $post, ShowFeedPost $showFeedPost): FeedPostResource
    {
        Gate::authorize('view', $post);

        /** @var User $viewer */
        $viewer = $request->user();

        $payload = $showFeedPost($viewer, $post);
        $payload['analysis']->setAttribute('liked_by_me', $payload['liked_by_me']);
        $payload['analysis']->setAttribute('video_url', $payload['video_url']);

        return FeedPostResource::make($payload['analysis']);
    }
}
