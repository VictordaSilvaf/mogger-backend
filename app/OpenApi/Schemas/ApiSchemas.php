<?php

declare(strict_types=1);

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'User',
    type: 'object',
    required: ['id', 'name', 'email'],
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'email', type: 'string', format: 'email'),
        new OA\Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'Profile',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'username', type: 'string'),
        new OA\Property(property: 'display_name', type: 'string', nullable: true),
        new OA\Property(property: 'bio', type: 'string', nullable: true),
        new OA\Property(property: 'default_visibility', type: 'string', enum: ['private', 'public']),
        new OA\Property(property: 'is_public_profile', type: 'boolean'),
        new OA\Property(property: 'avatar_url', type: 'string', nullable: true),
        new OA\Property(property: 'banner_url', type: 'string', nullable: true),
        new OA\Property(property: 'xp', type: 'integer'),
        new OA\Property(property: 'level', type: 'integer'),
        new OA\Property(property: 'aura_tier', type: 'string', enum: ['comum', 'rara', 'epica', 'lendaria', 'divina', 'cosmica']),
        new OA\Property(property: 'total_aura', type: 'integer'),
        new OA\Property(property: 'measurements', type: 'integer'),
        new OA\Property(property: 'best_tier_id', type: 'string', nullable: true, enum: ['comum', 'rara', 'epica', 'lendaria', 'divina', 'cosmica']),
        new OA\Property(property: 'streak_days', type: 'integer'),
        new OA\Property(property: 'last_measure_date', type: 'string', format: 'date', nullable: true),
        new OA\Property(property: 'subscription_tier', type: 'string', enum: ['free', 'ascendente', 'lendario', 'divino']),
        new OA\Property(property: 'subscription_expires_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'revenuecat_app_user_id', type: 'string', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'AuthSession',
    type: 'object',
    required: ['token', 'user'],
    properties: [
        new OA\Property(property: 'token', type: 'string'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
        new OA\Property(property: 'profile', ref: '#/components/schemas/Profile', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'Me',
    type: 'object',
    required: ['user'],
    properties: [
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
        new OA\Property(property: 'profile', ref: '#/components/schemas/Profile', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'Connection',
    type: 'object',
    properties: [
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'username', type: 'string', nullable: true),
        new OA\Property(property: 'display_name', type: 'string', nullable: true),
        new OA\Property(property: 'avatar_url', type: 'string', nullable: true),
        new OA\Property(property: 'level', type: 'integer', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'FeedPost',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'status', type: 'string', enum: ['pending_upload', 'queued', 'processing', 'completed', 'failed']),
        new OA\Property(property: 'posted_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'visibility', type: 'string', enum: ['private', 'public']),
        new OA\Property(property: 'title', type: 'string', nullable: true),
        new OA\Property(property: 'score', type: 'integer', nullable: true),
        new OA\Property(property: 'tier_id', type: 'string', nullable: true, enum: ['comum', 'rara', 'epica', 'lendaria', 'divina', 'cosmica']),
        new OA\Property(property: 'username', type: 'string', nullable: true),
        new OA\Property(property: 'display_name', type: 'string', nullable: true),
        new OA\Property(property: 'avatar_url', type: 'string', nullable: true),
        new OA\Property(property: 'level', type: 'integer', nullable: true),
        new OA\Property(property: 'thumbnail_sm_url', type: 'string', nullable: true),
        new OA\Property(property: 'thumbnail_md_url', type: 'string', nullable: true),
        new OA\Property(property: 'thumbnail_lg_url', type: 'string', nullable: true),
        new OA\Property(property: 'like_count', type: 'integer'),
        new OA\Property(property: 'comment_count', type: 'integer'),
        new OA\Property(property: 'liked_by_me', type: 'boolean'),
        new OA\Property(property: 'video_url', type: 'string', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'PostComment',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'analysis_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'body', type: 'string'),
        new OA\Property(property: 'parent_id', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'like_count', type: 'integer'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'username', type: 'string', nullable: true),
        new OA\Property(property: 'display_name', type: 'string', nullable: true),
        new OA\Property(property: 'avatar_url', type: 'string', nullable: true),
        new OA\Property(property: 'liked_by_me', type: 'boolean'),
    ],
)]
#[OA\Schema(
    schema: 'SocialNotification',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'type', type: 'string', enum: ['follow', 'post_like', 'comment', 'comment_like', 'duel', 'duel_ended']),
        new OA\Property(property: 'analysis_id', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'comment_id', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'read_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(
            property: 'actor',
            type: 'object',
            nullable: true,
            properties: [
                new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
                new OA\Property(property: 'username', type: 'string', nullable: true),
                new OA\Property(property: 'display_name', type: 'string', nullable: true),
                new OA\Property(property: 'avatar_url', type: 'string', nullable: true),
            ],
        ),
    ],
)]
#[OA\Schema(
    schema: 'Challenge',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'type', type: 'string', enum: ['weekly', 'monthly', 'seasonal', 'duel', 'community', 'tier_hunt', 'streak']),
        new OA\Property(property: 'status', type: 'string', enum: ['draft', 'active', 'ended']),
        new OA\Property(property: 'title', type: 'string'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'rules', type: 'object', nullable: true, additionalProperties: true),
        new OA\Property(property: 'reward_xp', type: 'integer'),
        new OA\Property(property: 'starts_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'ends_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_by', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'opponent_analysis_id', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'opponent_user_id', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'LeaderboardEntry',
    type: 'object',
    properties: [
        new OA\Property(property: 'rank', type: 'integer'),
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'analysis_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'score', type: 'integer', nullable: true),
        new OA\Property(property: 'tier_id', type: 'string', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'username', type: 'string', nullable: true),
        new OA\Property(property: 'display_name', type: 'string', nullable: true),
        new OA\Property(property: 'avatar_url', type: 'string', nullable: true),
        new OA\Property(property: 'level', type: 'integer', nullable: true),
        new OA\Property(property: 'thumbnail_sm_url', type: 'string', nullable: true),
        new OA\Property(property: 'thumbnail_md_url', type: 'string', nullable: true),
        new OA\Property(property: 'thumbnail_lg_url', type: 'string', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'VideoAnalysisResult',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'analysis_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'tier_id', type: 'string', enum: ['comum', 'rara', 'epica', 'lendaria', 'divina', 'cosmica']),
        new OA\Property(property: 'score', type: 'integer'),
        new OA\Property(property: 'metrics', type: 'object', additionalProperties: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'VideoAnalysis',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'status', type: 'string', enum: ['pending_upload', 'queued', 'processing', 'completed', 'failed']),
        new OA\Property(property: 'source', type: 'string', enum: ['camera', 'gallery']),
        new OA\Property(property: 'storage_key', type: 'string'),
        new OA\Property(property: 'content_type', type: 'string'),
        new OA\Property(property: 'duration_ms', type: 'integer'),
        new OA\Property(property: 'file_size_bytes', type: 'integer'),
        new OA\Property(property: 'error_message', type: 'string', nullable: true),
        new OA\Property(property: 'visibility', type: 'string', enum: ['private', 'public']),
        new OA\Property(property: 'posted_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'challenge_id', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'priority', type: 'integer'),
        new OA\Property(property: 'title', type: 'string', nullable: true),
        new OA\Property(property: 'thumbnail_sm_path', type: 'string', nullable: true),
        new OA\Property(property: 'thumbnail_md_path', type: 'string', nullable: true),
        new OA\Property(property: 'thumbnail_lg_path', type: 'string', nullable: true),
        new OA\Property(property: 'completed_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'result', ref: '#/components/schemas/VideoAnalysisResult', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'VersionPolicy',
    type: 'object',
    properties: [
        new OA\Property(property: 'min_version', type: 'string'),
        new OA\Property(property: 'latest_version', type: 'string'),
        new OA\Property(property: 'force_update', type: 'boolean'),
        new OA\Property(property: 'message', type: 'string', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'Quota',
    type: 'object',
    properties: [
        new OA\Property(property: 'tier', type: 'string', enum: ['free', 'ascendente', 'lendario', 'divino']),
        new OA\Property(property: 'dailyUsed', type: 'integer'),
        new OA\Property(property: 'monthlyUsed', type: 'integer'),
        new OA\Property(property: 'dailyLimit', type: 'integer'),
        new OA\Property(property: 'monthlyLimit', type: 'integer'),
        new OA\Property(property: 'dailyRemaining', type: 'integer'),
        new OA\Property(property: 'monthlyRemaining', type: 'integer'),
        new OA\Property(property: 'priority', description: 'Queue priority for analyses'),
    ],
)]
#[OA\Schema(
    schema: 'ValidationError',
    type: 'object',
    properties: [
        new OA\Property(property: 'message', type: 'string'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(
                type: 'array',
                items: new OA\Items(type: 'string'),
            ),
        ),
    ],
)]
#[OA\Schema(
    schema: 'DataProfile',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/Profile'),
    ],
)]
#[OA\Schema(
    schema: 'DataAuthSession',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/AuthSession'),
    ],
)]
#[OA\Schema(
    schema: 'DataMe',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/Me'),
    ],
)]
#[OA\Schema(
    schema: 'DataVideoAnalysis',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/VideoAnalysis'),
    ],
)]
#[OA\Schema(
    schema: 'DataVideoAnalysisResult',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/VideoAnalysisResult'),
    ],
)]
#[OA\Schema(
    schema: 'DataFeedPost',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/FeedPost'),
    ],
)]
#[OA\Schema(
    schema: 'DataPostComment',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/PostComment'),
    ],
)]
#[OA\Schema(
    schema: 'DataChallenge',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/Challenge'),
    ],
)]
#[OA\Schema(
    schema: 'DataVersionPolicy',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/VersionPolicy'),
    ],
)]
final class ApiSchemas
{
    private function __construct() {}
}
