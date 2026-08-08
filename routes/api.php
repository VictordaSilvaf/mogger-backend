<?php

declare(strict_types=1);

use App\Domain\Health\Http\Health;
use App\Http\Analysis\ConfirmUpload;
use App\Http\Analysis\IndexOwn;
use App\Http\Analysis\Show as ShowAnalysis;
use App\Http\Analysis\ShowResult;
use App\Http\Analysis\SignVideoUrls;
use App\Http\Analysis\Store as StoreAnalysis;
use App\Http\Analysis\UploadThumbnails;
use App\Http\Auth\Login;
use App\Http\Auth\Logout;
use App\Http\Auth\Me;
use App\Http\Auth\Register;
use App\Http\Challenge\Index as IndexChallenges;
use App\Http\Challenge\Join as JoinChallenge;
use App\Http\Challenge\Leaderboard as ChallengeLeaderboard;
use App\Http\Challenge\Show as ShowChallenge;
use App\Http\Duel\Store as StoreDuel;
use App\Http\Feed\Index as IndexFeed;
use App\Http\Feed\IndexUserPosts;
use App\Http\Feed\ShowPost;
use App\Http\Me\DeletePushToken;
use App\Http\Me\IndexNotifications;
use App\Http\Me\MarkNotificationsRead;
use App\Http\Me\Quota;
use App\Http\Me\StorePushToken;
use App\Http\Me\UpdateSubscription;
use App\Http\Meta\VersionPolicy;
use App\Http\Profile\ShowOwn;
use App\Http\Profile\Store;
use App\Http\Profile\Update;
use App\Http\Profile\UploadAvatar;
use App\Http\Profile\UploadBanner;
use App\Http\Social\Block;
use App\Http\Social\Counts;
use App\Http\Social\DeleteComment;
use App\Http\Social\Follow;
use App\Http\Social\Followers;
use App\Http\Social\Following;
use App\Http\Social\IndexComments;
use App\Http\Social\LikeComment;
use App\Http\Social\LikePost;
use App\Http\Social\StoreComment;
use App\Http\Social\StoreReport;
use App\Http\Social\Unblock;
use App\Http\Social\Unfollow;
use App\Http\Social\UnlikeComment;
use App\Http\Social\UnlikePost;
use App\Http\Users\Search;
use App\Http\Users\Show;
use Illuminate\Support\Facades\Route;

Route::get('/health', Health::class);
Route::get('/app/version-policy', VersionPolicy::class);

Route::middleware('throttle:auth')->group(function (): void {
    Route::post('/auth/register', Register::class);
    Route::post('/auth/login', Login::class);
});

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/auth/logout', Logout::class);
    Route::get('/auth/me', Me::class);

    Route::get('/me/profile', ShowOwn::class);
    Route::post('/me/profile', Store::class);
    Route::patch('/me/profile', Update::class);
    Route::post('/me/avatar', UploadAvatar::class);
    Route::post('/me/banner', UploadBanner::class);

    Route::get('/users/search', Search::class);
    Route::get('/users/{username}', Show::class)->where('username', '[A-Za-z0-9_]+');

    Route::post('/users/{user}/follow', Follow::class);
    Route::delete('/users/{user}/follow', Unfollow::class);
    Route::get('/users/{user}/followers', Followers::class);
    Route::get('/users/{user}/following', Following::class);
    Route::get('/users/{user}/counts', Counts::class);
    Route::get('/users/{user}/posts', IndexUserPosts::class);
    Route::post('/users/{user}/block', Block::class);
    Route::delete('/users/{user}/block', Unblock::class);

    Route::get('/feed', IndexFeed::class);
    Route::get('/posts/{post}', ShowPost::class);
    Route::post('/posts/{post}/likes', LikePost::class);
    Route::delete('/posts/{post}/likes', UnlikePost::class);
    Route::get('/posts/{post}/comments', IndexComments::class);
    Route::post('/posts/{post}/comments', StoreComment::class);
    Route::delete('/comments/{comment}', DeleteComment::class);
    Route::post('/comments/{comment}/likes', LikeComment::class);
    Route::delete('/comments/{comment}/likes', UnlikeComment::class);

    Route::get('/me/notifications', IndexNotifications::class);
    Route::post('/me/notifications/read', MarkNotificationsRead::class);
    Route::post('/reports', StoreReport::class);

    Route::get('/me/quota', Quota::class);
    Route::put('/me/subscription', UpdateSubscription::class);
    Route::get('/me/analyses', IndexOwn::class);
    Route::put('/me/push-tokens', StorePushToken::class);
    Route::delete('/me/push-tokens', DeletePushToken::class);

    Route::get('/challenges', IndexChallenges::class);
    Route::get('/challenges/{challenge}', ShowChallenge::class);
    Route::post('/challenges/{challenge}/join', JoinChallenge::class);
    Route::get('/challenges/{challenge}/leaderboard', ChallengeLeaderboard::class);
    Route::post('/duels', StoreDuel::class);

    Route::post('/analyses', StoreAnalysis::class);
    Route::get('/analyses/{analysis}', ShowAnalysis::class);
    Route::get('/analyses/{analysis}/result', ShowResult::class);
    Route::post('/analyses/{analysis}/thumbnails', UploadThumbnails::class);
    Route::post('/analyses/{analysis}/confirm-upload', ConfirmUpload::class);
    Route::post('/videos/signed-urls', SignVideoUrls::class);
});
