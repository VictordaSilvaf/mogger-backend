<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

final class MeChallengeAndAnalysisPaths
{
    private function __construct() {}

    #[OA\Get(
        path: '/api/v1/me/quota',
        operationId: 'quota',
        summary: 'Analysis quota for current user',
        security: [['sanctum' => []]],
        tags: ['Me'],
        responses: [
            new OA\Response(response: 200, description: 'Quota', content: new OA\JsonContent(ref: '#/components/schemas/Quota')),
        ],
    )]
    public function quota(): void {}

    #[OA\Put(
        path: '/api/v1/me/subscription',
        operationId: 'updateSubscription',
        summary: 'Update subscription state (client sync)',
        security: [['sanctum' => []]],
        tags: ['Me'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['subscription_tier'],
                properties: [
                    new OA\Property(property: 'subscription_tier', type: 'string', enum: ['free', 'ascendente', 'lendario', 'divino']),
                    new OA\Property(property: 'subscription_expires_at', type: 'string', format: 'date-time', nullable: true),
                    new OA\Property(property: 'revenuecat_app_user_id', type: 'string', nullable: true, maxLength: 255),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated profile', content: new OA\JsonContent(ref: '#/components/schemas/DataProfile')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function updateSubscription(): void {}

    #[OA\Get(
        path: '/api/v1/me/analyses',
        operationId: 'indexOwnAnalyses',
        summary: 'List own analyses',
        security: [['sanctum' => []]],
        tags: ['Me'],
        parameters: [
            new OA\QueryParameter(name: 'cursor', required: false, schema: new OA\Schema(type: 'string', nullable: true)),
            new OA\QueryParameter(name: 'limit', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 50)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Analyses',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/VideoAnalysis')),
                    ],
                ),
            ),
        ],
    )]
    public function indexOwnAnalyses(): void {}

    #[OA\Put(
        path: '/api/v1/me/push-tokens',
        operationId: 'upsertPushToken',
        summary: 'Register or update a push token',
        security: [['sanctum' => []]],
        tags: ['Me'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['token', 'platform'],
                properties: [
                    new OA\Property(property: 'token', type: 'string', maxLength: 512),
                    new OA\Property(property: 'platform', type: 'string', enum: ['ios', 'android']),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Stored',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'token', type: 'string'),
                                new OA\Property(property: 'platform', type: 'string', enum: ['ios', 'android']),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function upsertPushToken(): void {}

    #[OA\Delete(
        path: '/api/v1/me/push-tokens',
        operationId: 'deletePushToken',
        summary: 'Delete a push token',
        security: [['sanctum' => []]],
        tags: ['Me'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['token', 'platform'],
                properties: [
                    new OA\Property(property: 'token', type: 'string', maxLength: 512),
                    new OA\Property(property: 'platform', type: 'string', enum: ['ios', 'android']),
                ],
            ),
        ),
        responses: [new OA\Response(response: 204, description: 'Deleted')],
    )]
    public function deletePushToken(): void {}

    #[OA\Get(
        path: '/api/v1/challenges',
        operationId: 'indexChallenges',
        summary: 'List challenges',
        security: [['sanctum' => []]],
        tags: ['Challenges'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Challenges',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Challenge')),
                    ],
                ),
            ),
        ],
    )]
    public function indexChallenges(): void {}

    #[OA\Get(
        path: '/api/v1/challenges/{challenge}',
        operationId: 'showChallenge',
        summary: 'Show a challenge',
        security: [['sanctum' => []]],
        tags: ['Challenges'],
        parameters: [new OA\PathParameter(name: 'challenge', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Challenge with viewer state',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            allOf: [
                                new OA\Schema(ref: '#/components/schemas/Challenge'),
                                new OA\Schema(
                                    properties: [
                                        new OA\Property(property: 'my_participation', type: 'boolean'),
                                        new OA\Property(
                                            property: 'my_entry',
                                            type: 'object',
                                            nullable: true,
                                            properties: [
                                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                                new OA\Property(property: 'analysis_id', type: 'string', format: 'uuid'),
                                                new OA\Property(property: 'score', type: 'integer', nullable: true),
                                                new OA\Property(property: 'tier_id', type: 'string', nullable: true),
                                            ],
                                        ),
                                        new OA\Property(property: 'has_submission', type: 'boolean'),
                                    ],
                                ),
                            ],
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function showChallenge(): void {}

    #[OA\Post(
        path: '/api/v1/challenges/{challenge}/join',
        operationId: 'joinChallenge',
        summary: 'Join a challenge',
        security: [['sanctum' => []]],
        tags: ['Challenges'],
        parameters: [new OA\PathParameter(name: 'challenge', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Joined',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'challenge_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'joined_at', type: 'string', format: 'date-time'),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function joinChallenge(): void {}

    #[OA\Get(
        path: '/api/v1/challenges/{challenge}/leaderboard',
        operationId: 'challengeLeaderboard',
        summary: 'Challenge leaderboard',
        security: [['sanctum' => []]],
        tags: ['Challenges'],
        parameters: [
            new OA\PathParameter(name: 'challenge', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\QueryParameter(name: 'limit', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 50)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Leaderboard entries',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/LeaderboardEntry')),
                    ],
                ),
            ),
        ],
    )]
    public function leaderboard(): void {}

    #[OA\Post(
        path: '/api/v1/duels',
        operationId: 'createDuel',
        summary: 'Create a duel challenge',
        security: [['sanctum' => []]],
        tags: ['Challenges'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['opponent_user_id', 'opponent_analysis_id'],
                properties: [
                    new OA\Property(property: 'opponent_user_id', type: 'string', format: 'uuid'),
                    new OA\Property(property: 'opponent_analysis_id', type: 'string', format: 'uuid'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: '#/components/schemas/DataChallenge')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function createDuel(): void {}

    #[OA\Post(
        path: '/api/v1/analyses',
        operationId: 'createAnalysis',
        summary: 'Create a video analysis and receive upload URL',
        security: [['sanctum' => []]],
        tags: ['Analysis'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['source', 'duration_ms', 'file_size_bytes', 'content_type', 'file_name'],
                properties: [
                    new OA\Property(property: 'source', type: 'string', enum: ['camera', 'gallery']),
                    new OA\Property(property: 'duration_ms', type: 'integer', minimum: 1, maximum: 60000),
                    new OA\Property(property: 'file_size_bytes', type: 'integer', minimum: 1, maximum: 52428800),
                    new OA\Property(property: 'content_type', type: 'string', enum: ['video/mp4', 'video/quicktime']),
                    new OA\Property(property: 'file_name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'visibility', type: 'string', enum: ['private', 'public']),
                    new OA\Property(property: 'challenge_id', type: 'string', format: 'uuid', nullable: true),
                    new OA\Property(property: 'title', type: 'string', nullable: true, maxLength: 80),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Analysis created with upload instructions',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'analysis', ref: '#/components/schemas/VideoAnalysis'),
                                new OA\Property(property: 'upload_url', type: 'string'),
                                new OA\Property(property: 'storage_key', type: 'string'),
                                new OA\Property(property: 'headers', type: 'object', additionalProperties: true),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function createAnalysis(): void {}

    #[OA\Get(
        path: '/api/v1/analyses/{analysis}',
        operationId: 'showAnalysis',
        summary: 'Show an analysis',
        security: [['sanctum' => []]],
        tags: ['Analysis'],
        parameters: [new OA\PathParameter(name: 'analysis', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(response: 200, description: 'Analysis', content: new OA\JsonContent(ref: '#/components/schemas/DataVideoAnalysis')),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function showAnalysis(): void {}

    #[OA\Get(
        path: '/api/v1/analyses/{analysis}/result',
        operationId: 'showAnalysisResult',
        summary: 'Show analysis result',
        security: [['sanctum' => []]],
        tags: ['Analysis'],
        parameters: [new OA\PathParameter(name: 'analysis', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(response: 200, description: 'Result', content: new OA\JsonContent(ref: '#/components/schemas/DataVideoAnalysisResult')),
            new OA\Response(response: 404, description: 'Result not ready'),
        ],
    )]
    public function showResult(): void {}

    #[OA\Post(
        path: '/api/v1/analyses/{analysis}/thumbnails',
        operationId: 'presignThumbnails',
        summary: 'Presign thumbnail upload URLs',
        security: [['sanctum' => []]],
        tags: ['Analysis'],
        parameters: [new OA\PathParameter(name: 'analysis', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'content_type', type: 'string', enum: ['image/jpeg', 'image/png', 'image/webp']),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Presigned thumbnail uploads',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(
                                    property: 'sm',
                                    properties: [
                                        new OA\Property(property: 'upload_url', type: 'string'),
                                        new OA\Property(property: 'storage_key', type: 'string'),
                                        new OA\Property(property: 'headers', type: 'object', additionalProperties: true),
                                    ],
                                    type: 'object',
                                ),
                                new OA\Property(property: 'md', type: 'object', additionalProperties: true),
                                new OA\Property(property: 'lg', type: 'object', additionalProperties: true),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function thumbnails(): void {}

    #[OA\Post(
        path: '/api/v1/analyses/{analysis}/confirm-upload',
        operationId: 'confirmUpload',
        summary: 'Confirm video upload and queue analysis',
        security: [['sanctum' => []]],
        tags: ['Analysis'],
        parameters: [new OA\PathParameter(name: 'analysis', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(response: 200, description: 'Queued', content: new OA\JsonContent(ref: '#/components/schemas/DataVideoAnalysis')),
        ],
    )]
    public function confirmUpload(): void {}

    #[OA\Post(
        path: '/api/v1/videos/signed-urls',
        operationId: 'signVideoUrls',
        summary: 'Resolve signed video URLs for analyses',
        security: [['sanctum' => []]],
        tags: ['Analysis'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['analysis_ids'],
                properties: [
                    new OA\Property(
                        property: 'analysis_ids',
                        type: 'array',
                        maxItems: 40,
                        items: new OA\Items(type: 'string', format: 'uuid'),
                    ),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Signed URLs keyed by analysis id',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'urls',
                            type: 'object',
                            additionalProperties: new OA\AdditionalProperties(type: 'string'),
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function signVideoUrls(): void {}

    #[OA\Post(
        path: '/webhooks/revenuecat',
        operationId: 'revenueCatWebhook',
        summary: 'RevenueCat subscription webhook',
        description: 'Authenticated with `Authorization: Bearer {REVENUECAT_WEBHOOK_SECRET}`.',
        security: [],
        tags: ['Webhooks'],
        parameters: [
            new OA\HeaderParameter(
                name: 'Authorization',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'Bearer test-rc-secret'),
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(type: 'object', additionalProperties: true),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Accepted',
                content: new OA\JsonContent(
                    properties: [new OA\Property(property: 'ok', type: 'boolean', example: true)],
                ),
            ),
            new OA\Response(response: 401, description: 'Invalid webhook secret'),
        ],
    )]
    public function revenueCatWebhook(): void {}
}
