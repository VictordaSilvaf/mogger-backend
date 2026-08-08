<?php

declare(strict_types=1);

use App\Models\AppVersionPolicy;

test('to array', function (): void {
    $policy = AppVersionPolicy::factory()->create()->refresh();

    expect(array_keys($policy->toArray()))
        ->toBe([
            'id',
            'min_version',
            'latest_version',
            'force_update',
            'message',
            'created_at',
            'updated_at',
        ]);
});
