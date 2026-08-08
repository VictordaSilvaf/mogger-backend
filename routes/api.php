<?php

declare(strict_types=1);

use App\Domain\Health\Http\Health;
use App\Http\Auth\Login;
use App\Http\Auth\Logout;
use App\Http\Auth\Me;
use App\Http\Auth\Register;
use App\Http\Meta\VersionPolicy;
use App\Http\Profile\ShowOwn;
use App\Http\Profile\Store;
use App\Http\Profile\Update;
use App\Http\Profile\UploadAvatar;
use App\Http\Profile\UploadBanner;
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
});
