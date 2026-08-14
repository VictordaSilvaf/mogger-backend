<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

final class ProfileAndUserPaths
{
    private function __construct() {}

    #[OA\Get(
        path: '/api/v1/me/profile',
        operationId: 'showOwnProfile',
        summary: 'Get own profile',
        security: [['sanctum' => []]],
        tags: ['Profile'],
        responses: [
            new OA\Response(response: 200, description: 'Profile', content: new OA\JsonContent(ref: '#/components/schemas/DataProfile')),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Profile not found'),
        ],
    )]
    public function showOwnProfile(): void {}

    #[OA\Post(
        path: '/api/v1/me/profile',
        operationId: 'createProfile',
        summary: 'Create own profile',
        security: [['sanctum' => []]],
        tags: ['Profile'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['username'],
                properties: [
                    new OA\Property(property: 'username', type: 'string', pattern: '^[a-zA-Z0-9_]{3,24}$'),
                    new OA\Property(property: 'display_name', type: 'string', nullable: true, maxLength: 80),
                    new OA\Property(property: 'bio', type: 'string', nullable: true, maxLength: 280),
                    new OA\Property(property: 'default_visibility', type: 'string', enum: ['private', 'public']),
                    new OA\Property(property: 'is_public_profile', type: 'boolean'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: '#/components/schemas/DataProfile')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function createProfile(): void {}

    #[OA\Patch(
        path: '/api/v1/me/profile',
        operationId: 'updateProfile',
        summary: 'Update own profile',
        security: [['sanctum' => []]],
        tags: ['Profile'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'username', type: 'string', pattern: '^[a-zA-Z0-9_]{3,24}$'),
                    new OA\Property(property: 'display_name', type: 'string', nullable: true, maxLength: 80),
                    new OA\Property(property: 'bio', type: 'string', nullable: true, maxLength: 280),
                    new OA\Property(property: 'default_visibility', type: 'string', enum: ['private', 'public']),
                    new OA\Property(property: 'is_public_profile', type: 'boolean'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: '#/components/schemas/DataProfile')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function updateProfile(): void {}

    #[OA\Post(
        path: '/api/v1/me/avatar',
        operationId: 'uploadAvatar',
        summary: 'Upload avatar image',
        security: [['sanctum' => []]],
        tags: ['Profile'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['avatar'],
                    properties: [
                        new OA\Property(property: 'avatar', type: 'string', format: 'binary'),
                    ],
                ),
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: '#/components/schemas/DataProfile')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function uploadAvatar(): void {}

    #[OA\Post(
        path: '/api/v1/me/banner',
        operationId: 'uploadBanner',
        summary: 'Upload banner image',
        security: [['sanctum' => []]],
        tags: ['Profile'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['banner'],
                    properties: [
                        new OA\Property(property: 'banner', type: 'string', format: 'binary'),
                    ],
                ),
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: '#/components/schemas/DataProfile')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function uploadBanner(): void {}

    #[OA\Get(
        path: '/api/v1/users/search',
        operationId: 'searchUsers',
        summary: 'Search public profiles',
        security: [['sanctum' => []]],
        tags: ['Users'],
        parameters: [
            new OA\QueryParameter(name: 'q', required: true, schema: new OA\Schema(type: 'string', minLength: 1, maxLength: 64)),
            new OA\QueryParameter(name: 'limit', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 30)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Matching profiles',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/Profile'),
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function searchUsers(): void {}

    #[OA\Get(
        path: '/api/v1/users/{username}',
        operationId: 'showUser',
        summary: 'Show public profile by username',
        security: [['sanctum' => []]],
        tags: ['Users'],
        parameters: [
            new OA\PathParameter(name: 'username', required: true, schema: new OA\Schema(type: 'string', pattern: '^[A-Za-z0-9_]+$')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Profile', content: new OA\JsonContent(ref: '#/components/schemas/DataProfile')),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function showUser(): void {}
}
