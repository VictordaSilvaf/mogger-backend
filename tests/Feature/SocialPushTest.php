<?php

declare(strict_types=1);

use App\Domain\Analysis\Events\AnalysisCompleted;
use App\Enums\AuraTier;
use App\Jobs\SendExpoPushJob;
use App\Models\DevicePushToken;
use App\Models\Profile;
use App\Models\User;
use App\Models\VideoAnalysis;
use App\Models\VideoAnalysisResult;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

it('sends an expo push when a user is followed', function (): void {
    Http::fake([
        'https://exp.host/--/api/v2/push/send' => Http::response(['data' => []], 200),
    ]);

    $follower = User::factory()->create();
    Profile::factory()->for($follower)->create(['display_name' => 'Grace']);
    $target = User::factory()->create();
    Profile::factory()->for($target)->create();
    DevicePushToken::factory()->for($target)->create([
        'token' => 'ExponentPushToken[follow-me]',
    ]);

    $this->actingAs($follower)
        ->postJson('/api/v1/users/'.$target->id.'/follow')
        ->assertCreated();

    Http::assertSent(function (Illuminate\Http\Client\Request $request): bool {
        return $request->url() === 'https://exp.host/--/api/v2/push/send'
            && $request['0']['to'] === 'ExponentPushToken[follow-me]'
            && str_contains((string) $request['0']['body'], 'começou a seguir você');
    });
});

it('does not call expo when the recipient has no tokens', function (): void {
    Http::fake();

    $follower = User::factory()->create();
    Profile::factory()->for($follower)->create();
    $target = User::factory()->create();
    Profile::factory()->for($target)->create();

    $this->actingAs($follower)
        ->postJson('/api/v1/users/'.$target->id.'/follow')
        ->assertCreated();

    Http::assertNothingSent();
});

it('pushes aura pronta when an analysis completes', function (): void {
    Http::fake([
        'https://exp.host/--/api/v2/push/send' => Http::response(['data' => []], 200),
    ]);

    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    DevicePushToken::factory()->for($user)->create([
        'token' => 'ExponentPushToken[aura]',
    ]);
    $analysis = VideoAnalysis::factory()->for($user)->public()->completed()->create();
    VideoAnalysisResult::factory()->for($analysis, 'analysis')->create([
        'tier_id' => AuraTier::Rara,
        'score' => 180,
    ]);

    AnalysisCompleted::dispatch($analysis->load('result'));

    Http::assertSent(function (Illuminate\Http\Client\Request $request) use ($analysis): bool {
        return $request->url() === 'https://exp.host/--/api/v2/push/send'
            && $request['0']['title'] === 'Aura pronta'
            && str_contains((string) $request['0']['body'], 'RARA')
            && $request['0']['data']['type'] === 'analysis_completed'
            && $request['0']['data']['analysisId'] === $analysis->id;
    });
});

it('dispatches the push job on the push queue', function (): void {
    Queue::fake();

    $follower = User::factory()->create();
    Profile::factory()->for($follower)->create();
    $target = User::factory()->create();
    Profile::factory()->for($target)->create();
    DevicePushToken::factory()->for($target)->create();

    $this->actingAs($follower)
        ->postJson('/api/v1/users/'.$target->id.'/follow')
        ->assertCreated();

    Queue::assertPushedOn('push', SendExpoPushJob::class);
});
