<?php

declare(strict_types=1);

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Mogger API',
    description: 'HTTP API for Mogger (Medidor de Aura). Authenticated routes expect a Sanctum bearer token.',
    contact: new OA\Contact(name: 'Mogger', email: 'hello@mogger.app'),
)]
#[OA\Server(
    url: '/',
    description: 'Current application host',
)]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    description: 'Laravel Sanctum personal access token. Use the `token` value returned by register/login.',
    scheme: 'bearer',
    bearerFormat: 'Sanctum',
)]
#[OA\Tag(name: 'Health', description: 'Service health checks')]
#[OA\Tag(name: 'Meta', description: 'App metadata and version policy')]
#[OA\Tag(name: 'Auth', description: 'Registration, login, and session')]
#[OA\Tag(name: 'Profile', description: 'Current user profile and media')]
#[OA\Tag(name: 'Users', description: 'Public profiles and user search')]
#[OA\Tag(name: 'Social', description: 'Follows, blocks, likes, comments, and reports')]
#[OA\Tag(name: 'Feed', description: 'Home feed and posts')]
#[OA\Tag(name: 'Notifications', description: 'In-app notifications')]
#[OA\Tag(name: 'Me', description: 'Current user quota, subscription, analyses, and push tokens')]
#[OA\Tag(name: 'Challenges', description: 'Challenges, leaderboards, and duels')]
#[OA\Tag(name: 'Analysis', description: 'Video upload, analysis lifecycle, and results')]
#[OA\Tag(name: 'Webhooks', description: 'Third-party webhooks')]
final class OpenApiSpec
{
    private function __construct() {}
}
