<?php

declare(strict_types=1);

use App\Domain\Profile\Actions\FindVisibleProfile;
use App\Models\Profile;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

it('shows public profiles to guests', function (): void {
    Profile::factory()->create([
        'username' => 'ada',
        'is_public_profile' => true,
    ]);

    $profile = app(FindVisibleProfile::class)('ADA', null);

    expect($profile->username)->toBe('ada');
});

it('hides private profiles from guests', function (): void {
    Profile::factory()->private()->create([
        'username' => 'secret',
    ]);

    expect(fn (): Profile => app(FindVisibleProfile::class)('secret', null))
        ->toThrow(NotFoundHttpException::class);
});
