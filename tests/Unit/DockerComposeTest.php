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
    /** @var array{services: array<string, array<string, mixed>>, volumes?: array<string, mixed>} $compose */
    $compose = Yaml::parseFile(base_path('docker-compose.prod.yml'));

    expect($compose['services'])->toHaveKeys([
        'app',
        'horizon',
        'scheduler',
        'postgres',
        'redis',
    ])->not->toHaveKey('mailpit')
        ->not->toHaveKey('vite');

    expect($compose['services']['app']['build']['target'])->toBe('production')
        ->and($compose['services']['app']['environment']['CONTAINER_ROLE'])->toBe('app')
        ->and($compose['services']['app']['environment']['MEDIA_DISK'])->toBe('${MEDIA_DISK:-r2}')
        ->and($compose['services']['app']['environment']['MOGGER_AURA_AI_DRIVER'])->toBe('${MOGGER_AURA_AI_DRIVER:-openai}')
        ->and($compose['services']['app']['healthcheck']['test'])->toBe(['CMD', 'curl', '-fsS', 'http://127.0.0.1/up'])
        ->and($compose['services']['horizon']['command'])->toBe('php artisan horizon')
        ->and($compose['services']['horizon']['environment']['CONTAINER_ROLE'])->toBe('horizon')
        ->and($compose['services']['horizon']['environment']['RUN_MIGRATIONS'])->toBe('false')
        ->and($compose['services']['scheduler']['command'])->toBe('php artisan schedule:work')
        ->and($compose['services']['scheduler']['environment']['CONTAINER_ROLE'])->toBe('scheduler')
        ->and($compose['services']['postgres'])->not->toHaveKey('ports')
        ->and($compose['services']['redis'])->not->toHaveKey('ports')
        ->and($compose['volumes'])->toHaveKeys(['postgres_data', 'redis_data']);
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
        ->toContain('posix')
        ->toContain('ffmpeg')
        ->toContain('procps');
});

it('ships a production env template with required secrets', function (): void {
    $env = file_get_contents(base_path('.env.production.example'));

    expect($env)->not->toBeFalse()
        ->and($env)
        ->toContain('APP_KEY=')
        ->toContain('DB_PASSWORD=')
        ->toContain('MEDIA_DISK=r2')
        ->toContain('MOGGER_AURA_AI_DRIVER=openai')
        ->toContain('OPENAI_API_KEY=')
        ->toContain('RUN_MIGRATIONS=true');
});

it('runs migrations only for the app container role', function (): void {
    $entrypoint = file_get_contents(base_path('docker/entrypoint.prod.sh'));

    expect($entrypoint)->not->toBeFalse()
        ->and($entrypoint)
        ->toContain('CONTAINER_ROLE')
        ->toContain('role" = "app"')
        ->toContain('APP_KEY is required')
        ->toContain('php artisan optimize');
});
