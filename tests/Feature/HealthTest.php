<?php

declare(strict_types=1);

it('returns ok from the health endpoint', function (): void {
    $this->getJson('/api/v1/health')
        ->assertSuccessful()
        ->assertExactJson(['ok' => true]);
});
