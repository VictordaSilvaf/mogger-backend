<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

final class SocialAndFeedPaths
{
    private function __construct() {}

    #[OA\Post(
        path: '/api/v1/users/{user}/follow',
        operationId: 'followUser',
        summary: 'Follow a user',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'user', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Following',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [new OA\Property(property: 'following_id', type: 'string', format: 'uuid')],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function follow(): void {}

    #[OA\Delete(
        path: '/api/v1/users/{user}/follow',
        operationId: 'unfollowUser',
        summary: 'Unfollow a user',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'user', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [new OA\Response(response: 204, description: 'Unfollowed')],
    )]
    public function unfollow(): void {}

    #[OA\Get(
        path: '/api/v1/users/{user}/followers',
        operationId: 'listFollowers',
        summary: 'List followers',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [
            new OA\PathParameter(name: 'user', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\QueryParameter(name: 'limit', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 80)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Followers',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Connection')),
                    ],
                ),
            ),
        ],
    )]
    public function followers(): void {}

    #[OA\Get(
        path: '/api/v1/users/{user}/following',
        operationId: 'listFollowing',
        summary: 'List following',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [
            new OA\PathParameter(name: 'user', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\QueryParameter(name: 'limit', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 80)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Following',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Connection')),
                    ],
                ),
            ),
        ],
    )]
    public function following(): void {}

    #[OA\Get(
        path: '/api/v1/users/{user}/counts',
        operationId: 'socialCounts',
        summary: 'Social counters for a user',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'user', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Counts',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'posts', type: 'integer'),
                                new OA\Property(property: 'followers', type: 'integer'),
                                new OA\Property(property: 'following', type: 'integer'),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function counts(): void {}

    #[OA\Get(
        path: '/api/v1/users/{user}/posts',
        operationId: 'listUserPosts',
        summary: 'List posts for a user',
        security: [['sanctum' => []]],
        tags: ['Feed'],
        parameters: [
            new OA\PathParameter(name: 'user', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\QueryParameter(name: 'cursor', required: false, schema: new OA\Schema(type: 'string', nullable: true)),
            new OA\QueryParameter(name: 'limit', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 50)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Posts',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/FeedPost')),
                    ],
                ),
            ),
        ],
    )]
    public function userPosts(): void {}

    #[OA\Post(
        path: '/api/v1/users/{user}/block',
        operationId: 'blockUser',
        summary: 'Block a user',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'user', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Blocked',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [new OA\Property(property: 'blocked_id', type: 'string', format: 'uuid')],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function block(): void {}

    #[OA\Delete(
        path: '/api/v1/users/{user}/block',
        operationId: 'unblockUser',
        summary: 'Unblock a user',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'user', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [new OA\Response(response: 204, description: 'Unblocked')],
    )]
    public function unblock(): void {}

    #[OA\Get(
        path: '/api/v1/feed',
        operationId: 'indexFeed',
        summary: 'Home feed',
        security: [['sanctum' => []]],
        tags: ['Feed'],
        parameters: [
            new OA\QueryParameter(name: 'mode', required: false, schema: new OA\Schema(type: 'string', enum: ['all', 'following'])),
            new OA\QueryParameter(name: 'cursor', required: false, schema: new OA\Schema(type: 'string', nullable: true)),
            new OA\QueryParameter(name: 'limit', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 50)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Feed posts',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/FeedPost')),
                    ],
                ),
            ),
        ],
    )]
    public function feed(): void {}

    #[OA\Get(
        path: '/api/v1/posts/{post}',
        operationId: 'showPost',
        summary: 'Show a feed post',
        security: [['sanctum' => []]],
        tags: ['Feed'],
        parameters: [new OA\PathParameter(name: 'post', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(response: 200, description: 'Post', content: new OA\JsonContent(ref: '#/components/schemas/DataFeedPost')),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function showPost(): void {}

    #[OA\Post(
        path: '/api/v1/posts/{post}/likes',
        operationId: 'likePost',
        summary: 'Like a post',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'post', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Liked',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'liked', type: 'boolean', example: true),
                                new OA\Property(property: 'like_count', type: 'integer'),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function likePost(): void {}

    #[OA\Delete(
        path: '/api/v1/posts/{post}/likes',
        operationId: 'unlikePost',
        summary: 'Unlike a post',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'post', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Unliked',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'liked', type: 'boolean', example: false),
                                new OA\Property(property: 'like_count', type: 'integer'),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function unlikePost(): void {}

    #[OA\Get(
        path: '/api/v1/posts/{post}/comments',
        operationId: 'indexComments',
        summary: 'List comments on a post',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [
            new OA\PathParameter(name: 'post', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\QueryParameter(name: 'cursor', required: false, schema: new OA\Schema(type: 'string', nullable: true)),
            new OA\QueryParameter(name: 'limit', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 50)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Comments',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/PostComment')),
                    ],
                ),
            ),
        ],
    )]
    public function indexComments(): void {}

    #[OA\Post(
        path: '/api/v1/posts/{post}/comments',
        operationId: 'storeComment',
        summary: 'Add a comment',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'post', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['body'],
                properties: [
                    new OA\Property(property: 'body', type: 'string', minLength: 1, maxLength: 500),
                    new OA\Property(property: 'parent_id', type: 'string', format: 'uuid', nullable: true),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: '#/components/schemas/DataPostComment')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function storeComment(): void {}

    #[OA\Delete(
        path: '/api/v1/comments/{comment}',
        operationId: 'deleteComment',
        summary: 'Delete a comment',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'comment', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [new OA\Response(response: 204, description: 'Deleted')],
    )]
    public function deleteComment(): void {}

    #[OA\Post(
        path: '/api/v1/comments/{comment}/likes',
        operationId: 'likeComment',
        summary: 'Like a comment',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'comment', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Liked',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'liked', type: 'boolean', example: true),
                                new OA\Property(property: 'like_count', type: 'integer'),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function likeComment(): void {}

    #[OA\Delete(
        path: '/api/v1/comments/{comment}/likes',
        operationId: 'unlikeComment',
        summary: 'Unlike a comment',
        security: [['sanctum' => []]],
        tags: ['Social'],
        parameters: [new OA\PathParameter(name: 'comment', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Unliked',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'liked', type: 'boolean', example: false),
                                new OA\Property(property: 'like_count', type: 'integer'),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function unlikeComment(): void {}

    #[OA\Get(
        path: '/api/v1/me/notifications',
        operationId: 'indexNotifications',
        summary: 'List notifications',
        security: [['sanctum' => []]],
        tags: ['Notifications'],
        parameters: [
            new OA\QueryParameter(name: 'cursor', required: false, schema: new OA\Schema(type: 'string', nullable: true)),
            new OA\QueryParameter(name: 'limit', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 50)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Notifications',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/SocialNotification')),
                    ],
                ),
            ),
        ],
    )]
    public function notifications(): void {}

    #[OA\Post(
        path: '/api/v1/me/notifications/read',
        operationId: 'markNotificationsRead',
        summary: 'Mark notifications as read',
        security: [['sanctum' => []]],
        tags: ['Notifications'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Updated count',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [new OA\Property(property: 'updated', type: 'integer')],
                            type: 'object',
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function markNotificationsRead(): void {}

    #[OA\Post(
        path: '/api/v1/reports',
        operationId: 'createReport',
        summary: 'Report content or a user',
        security: [['sanctum' => []]],
        tags: ['Social'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['reason'],
                properties: [
                    new OA\Property(property: 'reason', type: 'string', minLength: 3, maxLength: 500),
                    new OA\Property(property: 'reported_user_id', type: 'string', format: 'uuid', nullable: true),
                    new OA\Property(property: 'analysis_id', type: 'string', format: 'uuid', nullable: true),
                    new OA\Property(property: 'comment_id', type: 'string', format: 'uuid', nullable: true),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Created',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'reason', type: 'string'),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function report(): void {}
}
