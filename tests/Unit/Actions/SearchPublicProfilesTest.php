<?php

declare(strict_types=1);

use App\Domain\Profile\Actions\SearchPublicProfiles;
use App\Models\Profile;

it('clamps the search limit between one and thirty', function (): void {
    Profile::factory()->count(3)->sequence(
        ['username' => 'clamp_a', 'display_name' => 'Clamp'],
        ['username' => 'clamp_b', 'display_name' => 'Clamp'],
        ['username' => 'clamp_c', 'display_name' => 'Clamp'],
    )->create(['is_public_profile' => true]);

    $search = app(SearchPublicProfiles::class);

    expect($search('Clamp', 0))->toHaveCount(1)
        ->and($search('Clamp', 100))->toHaveCount(3);
});
