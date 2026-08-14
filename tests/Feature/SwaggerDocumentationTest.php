<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

it('serves the swagger ui at the api documentation route', function (): void {
    $this->get('/api/documentation')
        ->assertSuccessful()
        ->assertSee('swagger-ui', false);
});

it('serves the generated openapi document', function (): void {
    $docsPath = storage_path('api-docs/api-docs.json');

    expect(File::exists($docsPath))->toBeTrue();

    $this->get('/docs')
        ->assertSuccessful()
        ->assertJsonPath('openapi', '3.0.0')
        ->assertJsonPath('info.title', 'Mogger API')
        ->assertJsonStructure([
            'paths' => [
                '/api/v1/health',
                '/api/v1/auth/login',
                '/api/v1/analyses',
            ],
            'components' => [
                'securitySchemes' => [
                    'sanctum',
                ],
                'schemas' => [
                    'Profile',
                    'VideoAnalysis',
                ],
            ],
        ]);
});
