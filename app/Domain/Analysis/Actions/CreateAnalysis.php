<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Actions;

use App\Domain\Analysis\Contracts\SignsObjectStorage;
use App\Domain\Challenge\Actions\JoinChallenge;
use App\Domain\Challenge\Actions\ViewerCanSeeChallenge;
use App\Enums\ChallengeStatus;
use App\Enums\ProfileVisibility;
use App\Enums\VideoAnalysisStatus;
use App\Enums\VideoSource;
use App\Models\Challenge;
use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class CreateAnalysis
{
    public function __construct(
        private CountAnalysisQuota $countAnalysisQuota,
        private SignsObjectStorage $signsObjectStorage,
        private ViewerCanSeeChallenge $viewerCanSeeChallenge,
        private JoinChallenge $joinChallenge,
    ) {}

    /**
     * @param  array{
     *     source: string,
     *     duration_ms: int,
     *     file_size_bytes: int,
     *     content_type: string,
     *     file_name: string,
     *     visibility?: string,
     *     challenge_id?: string|null,
     *     title?: string|null
     * }  $data
     * @return array{analysis: VideoAnalysis, upload_url: string, storage_key: string, headers: array{Content-Type: string}}
     */
    public function __invoke(User $user, array $data): array
    {
        $profile = $user->profile;

        if ($profile === null) {
            throw new NotFoundHttpException;
        }

        $quota = ($this->countAnalysisQuota)($profile);

        if ($quota['exceeded']) {
            throw new HttpResponseException(response()->json([
                'code' => 'quota_exceeded',
                'tier' => $quota['tier']->value,
                'dailyUsed' => $quota['daily_used'],
                'monthlyUsed' => $quota['monthly_used'],
                'dailyLimit' => $quota['daily_limit'],
                'monthlyLimit' => $quota['monthly_limit'],
            ], 403));
        }

        $challengeId = $this->normalizedChallengeId($data['challenge_id'] ?? null);

        if ($challengeId !== null) {
            $challenge = $this->assertChallengeIsJoinable($user, $challengeId);
            ($this->joinChallenge)($user, $challenge);
            $this->assertChallengeSlotIsFree($user, $challengeId);
        }

        $visibility = $challengeId !== null || ($data['visibility'] ?? null) === ProfileVisibility::Public->value
            ? ProfileVisibility::Public
            : ProfileVisibility::Private;

        $rawTitle = $data['title'] ?? null;
        $title = $rawTitle !== null && mb_trim($rawTitle) !== ''
            ? mb_substr(mb_trim($rawTitle), 0, 80)
            : null;

        $analysisId = (string) Str::uuid();
        $storageKey = sprintf(
            'videos/%s/%s.%s',
            $user->id,
            $analysisId,
            $this->extensionFor($data['content_type'], $data['file_name']),
        );

        $ttl = config('mogger.presign.put_ttl_seconds');
        $ttl = is_int($ttl) ? $ttl : 900;

        $signed = $this->signsObjectStorage->temporaryUploadUrl(
            $storageKey,
            now()->addSeconds($ttl),
            ['Content-Type' => $data['content_type']],
        );

        $analysis = DB::transaction(function () use ($user, $data, $analysisId, $storageKey, $visibility, $challengeId, $title, $quota): VideoAnalysis {
            return $user->analyses()->create([
                'id' => $analysisId,
                'status' => VideoAnalysisStatus::PendingUpload,
                'source' => VideoSource::from($data['source']),
                'storage_key' => $storageKey,
                'content_type' => $data['content_type'],
                'duration_ms' => $data['duration_ms'],
                'file_size_bytes' => $data['file_size_bytes'],
                'visibility' => $visibility,
                'challenge_id' => $challengeId,
                'priority' => $quota['priority'],
                'title' => $title,
            ]);
        });

        return [
            'analysis' => $analysis,
            'upload_url' => $signed['url'],
            'storage_key' => $storageKey,
            'headers' => [
                'Content-Type' => $data['content_type'],
            ],
        ];
    }

    public function assertChallengeIsJoinable(User $user, string $challengeId): Challenge
    {
        $challenge = Challenge::query()->find($challengeId);

        if ($challenge === null || ! ($this->viewerCanSeeChallenge)($user, $challenge)) {
            throw new NotFoundHttpException;
        }

        if ($challenge->status !== ChallengeStatus::Active) {
            throw new HttpResponseException(response()->json([
                'code' => 'challenge_not_active',
                'message' => 'This challenge is not active.',
            ], 422));
        }

        return $challenge;
    }

    public function assertChallengeSlotIsFree(User $user, string $challengeId): void
    {
        $exists = VideoAnalysis::query()
            ->where('user_id', $user->id)
            ->where('challenge_id', $challengeId)
            ->whereIn('status', [
                VideoAnalysisStatus::Queued,
                VideoAnalysisStatus::Processing,
                VideoAnalysisStatus::Completed,
            ])
            ->exists();

        if (! $exists) {
            return;
        }

        throw new HttpResponseException(response()->json([
            'code' => 'challenge_entry_exists',
            'challenge_id' => $challengeId,
        ], 403));
    }

    public function extensionFor(string $contentType, string $fileName): string
    {
        $lower = mb_strtolower($fileName);

        if (str_ends_with($lower, '.mov') || $contentType === 'video/quicktime') {
            return 'mov';
        }

        return 'mp4';
    }

    public function normalizedChallengeId(mixed $challengeId): ?string
    {
        if (! is_string($challengeId) || $challengeId === '') {
            return null;
        }

        return $challengeId;
    }
}
