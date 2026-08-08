<?php

declare(strict_types=1);

use App\Models\AppVersionPolicy;
use Database\Seeders\AppVersionPolicySeeder;

it('returns the latest version policy', function (): void {
    AppVersionPolicy::factory()->create([
        'min_version' => '1.0.0',
        'latest_version' => '1.4.0',
        'force_update' => false,
        'message' => 'All good',
    ]);

    $this->getJson('/api/v1/app/version-policy')
        ->assertSuccessful()
        ->assertJsonPath('data.min_version', '1.0.0')
        ->assertJsonPath('data.latest_version', '1.4.0')
        ->assertJsonPath('data.force_update', false)
        ->assertJsonPath('data.message', 'All good');
});

it('returns fail-open defaults when no version policy exists', function (): void {
    $this->getJson('/api/v1/app/version-policy')
        ->assertSuccessful()
        ->assertJsonPath('data.min_version', '0.0.0')
        ->assertJsonPath('data.latest_version', '0.0.0')
        ->assertJsonPath('data.force_update', false)
        ->assertJsonPath('data.message', null);
});

it('returns a forcing update policy', function (): void {
    AppVersionPolicy::factory()->forcingUpdate()->create([
        'min_version' => '2.0.0',
        'latest_version' => '2.1.0',
    ]);

    $this->getJson('/api/v1/app/version-policy')
        ->assertSuccessful()
        ->assertJsonPath('data.force_update', true)
        ->assertJsonPath('data.min_version', '2.0.0');
});

it('seeds a default version policy', function (): void {
    $this->seed(AppVersionPolicySeeder::class);

    expect(AppVersionPolicy::query()->count())->toBe(1)
        ->and(AppVersionPolicy::query()->first()?->min_version)->toBe('1.0.0');
});

it('runs the database seeder', function (): void {
    $this->seed();

    expect(AppVersionPolicy::query()->count())->toBe(1);
});
