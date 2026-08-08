<?php

declare(strict_types=1);

use Symfony\Component\Yaml\Yaml;

it('defines development docker services', function (): void {
    /** @var array{services: array<string, array<string, mixed>>} $compose */
    $compose = Yaml::parseFile(base_path('docker-compose.yml'));

    expect($compose['services'])->toHaveKeys([
        'app',
        'horizon',
        'vite',
        'postgres',
        'redis',
        'mailpit',
    ]);

    expect($compose['services']['app']['build']['target'])->toBe('development')
        ->and($compose['services']['app']['ports'])->toContain('${APP_PORT:-8080}:80')
        ->and($compose['services']['horizon']['command'])->toBe('php artisan horizon');
});

it('defines production docker services', function (): void {
    /** @var array{services: array<string, array<string, mixed>>} $compose */
    $compose = Yaml::parseFile(base_path('docker-compose.prod.yml'));

    expect($compose['services'])->toHaveKeys([
        'app',
        'horizon',
        'scheduler',
        'postgres',
        'redis',
    ])->not->toHaveKey('mailpit');

    expect($compose['services']['app']['build']['target'])->toBe('production')
        ->and($compose['services']['horizon']['command'])->toBe('php artisan horizon')
        ->and($compose['services']['postgres'])->not->toHaveKey('ports')
        ->and($compose['services']['redis'])->not->toHaveKey('ports');
});

it('builds frankenphp images for development and production', function (): void {
    $dockerfile = file_get_contents(base_path('Dockerfile'));

    expect($dockerfile)->not->toBeFalse()
        ->and($dockerfile)
        ->toContain('dunglas/frankenphp:1-php8.5')
        ->toContain('AS development')
        ->toContain('AS production')
        ->toContain('pdo_pgsql')
        ->toContain('redis')
        ->toContain('sockets')
        ->toContain('posix');
});
