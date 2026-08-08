<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Analysis\Actions\ComputeAuraStub;
use App\Domain\Analysis\Contracts\ComputesAura;
use App\Domain\Analysis\Contracts\SignsObjectStorage;
use App\Domain\Analysis\Events\AnalysisQueued;
use App\Domain\Analysis\ObjectStorage\LocalObjectStorageSigner;
use App\Domain\Analysis\ObjectStorage\S3ObjectStorageSigner;
use App\Listeners\QueueAuraAnalysis;
use App\Models\Challenge;
use App\Models\PostComment;
use App\Models\VideoAnalysis;
use App\Policies\AnalysisPolicy;
use App\Policies\ChallengePolicy;
use App\Policies\PostCommentPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Horizon\Horizon;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ComputesAura::class, ComputeAuraStub::class);

        $this->app->singleton(SignsObjectStorage::class, function (): SignsObjectStorage {
            $disk = config('filesystems.media');
            $disk = is_string($disk) && $disk !== '' ? $disk : 'public';
            $driver = config('filesystems.disks.'.$disk.'.driver');

            if ($driver === 's3') {
                return new S3ObjectStorageSigner($disk);
            }

            return new LocalObjectStorageSigner;
        });
    }

    public function boot(): void
    {
        Gate::policy(VideoAnalysis::class, AnalysisPolicy::class);
        Gate::policy(PostComment::class, PostCommentPolicy::class);
        Gate::policy(Challenge::class, ChallengePolicy::class);
        Event::listen(AnalysisQueued::class, QueueAuraAnalysis::class);

        Horizon::auth(fn (): bool => $this->app->isLocal());

        RateLimiter::for('auth', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip() ?? 'guest');
        });

        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(60)->by((string) ($request->user()?->id ?: $request->ip() ?? 'guest'));
        });
    }
}
