<?php

declare(strict_types=1);

use App\Models\Profile;
use App\Models\User;
use App\Policies\ProfilePolicy;

it('allows viewing public profiles', function (): void {
    $policy = new ProfilePolicy;
    $profile = Profile::factory()->create(['is_public_profile' => true]);

    expect($policy->view(null, $profile))->toBeTrue()
        ->and($policy->view(User::factory()->create(), $profile))->toBeTrue();
});

it('allows only the owner to view a private profile', function (): void {
    $policy = new ProfilePolicy;
    $owner = User::factory()->create();
    $profile = Profile::factory()->for($owner)->private()->create();

    expect($policy->view($owner, $profile))->toBeTrue()
        ->and($policy->view(User::factory()->create(), $profile))->toBeFalse()
        ->and($policy->view(null, $profile))->toBeFalse();
});

it('allows creating a profile only when the user has none', function (): void {
    $policy = new ProfilePolicy;
    $user = User::factory()->create();

    expect($policy->create($user))->toBeTrue();

    Profile::factory()->for($user)->create();

    expect($policy->create($user->refresh()))->toBeFalse();
});

it('allows only the owner to update a profile', function (): void {
    $policy = new ProfilePolicy;
    $owner = User::factory()->create();
    $profile = Profile::factory()->for($owner)->create();

    expect($policy->update($owner, $profile))->toBeTrue()
        ->and($policy->update(User::factory()->create(), $profile))->toBeFalse();
});
