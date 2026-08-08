<?php

declare(strict_types=1);

use App\Enums\ProfileVisibility;
use App\Models\Profile;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Support\Str;

it('signs urls for the owner', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $analysis = VideoAnalysis::factory()->for($user)->queued()->create();

    $response = $this->actingAs($user)
        ->postJson('/api/v1/videos/signed-urls', [
            'analysis_ids' => [$analysis->id],
        ])
        ->assertSuccessful();

    $url = $response->json('urls.'.$analysis->id);

    expect($url)->toBeString()
        ->and($url)->toContain((string) $analysis->storage_key)
        ->and($url)->toContain('expires=');
});

it('signs urls for a public completed analysis', function (): void {
    $owner = User::factory()->create();
    Profile::factory()->for($owner)->create();
    $analysis = VideoAnalysis::factory()->for($owner)->public()->completed()->create();
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();

    $url = $this->actingAs($viewer)
        ->postJson('/api/v1/videos/signed-urls', [
            'analysis_ids' => [$analysis->id],
        ])
        ->assertSuccessful()
        ->json('urls.'.$analysis->id);

    expect($url)->toBeString()->not->toBeEmpty()->toContain((string) $analysis->storage_key);
});

it('returns forbidden when a third party requests a private video', function (): void {
    $owner = User::factory()->create();
    Profile::factory()->for($owner)->create();
    $analysis = VideoAnalysis::factory()->for($owner)->completed()->create([
        'visibility' => ProfileVisibility::Private,
    ]);
    $viewer = User::factory()->create();
    Profile::factory()->for($viewer)->create();

    $this->actingAs($viewer)
        ->postJson('/api/v1/videos/signed-urls', [
            'analysis_ids' => [$analysis->id],
        ])
        ->assertForbidden();
});

it('omits missing analysis ids', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();

    $this->actingAs($user)
        ->postJson('/api/v1/videos/signed-urls', [
            'analysis_ids' => [(string) Str::uuid()],
        ])
        ->assertSuccessful()
        ->assertExactJson(['urls' => []]);
});

it('rejects more than 40 analysis ids', function (): void {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create();
    $ids = collect(range(1, 41))->map(fn (): string => (string) Str::uuid())->all();

    $this->actingAs($user)
        ->postJson('/api/v1/videos/signed-urls', [
            'analysis_ids' => $ids,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['analysis_ids']);
});

it('requires authentication for signed urls', function (): void {
    $this->postJson('/api/v1/videos/signed-urls', [
        'analysis_ids' => [],
    ])->assertUnauthorized();
});
