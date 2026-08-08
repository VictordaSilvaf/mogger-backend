<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\DevicePushToken;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use JsonException;

final class SendExpoPushJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 30;

    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(
        public string $recipientId,
        public string $title,
        public string $body,
        public array $data = [],
    ) {
        $this->onQueue('push');
    }

    /**
     * @throws JsonException
     */
    public function handle(): void
    {
        $tokens = DevicePushToken::query()
            ->where('user_id', $this->recipientId)
            ->pluck('token')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $messages = [];

        foreach ($tokens as $token) {
            if (! is_string($token)) {
                continue;
            }

            $messages[] = [
                'to' => $token,
                'sound' => 'default',
                'title' => $this->title,
                'body' => $this->body,
                'data' => $this->data,
            ];
        }

        if ($messages === []) {
            return;
        }

        $url = config('mogger.expo_push.url');
        $url = is_string($url) && $url !== '' ? $url : 'https://exp.host/--/api/v2/push/send';

        $timeout = config('mogger.expo_push.timeout');
        $timeout = is_int($timeout) ? $timeout : 10;

        Http::timeout($timeout)
            ->acceptJson()
            ->withBody((string) json_encode($messages, JSON_THROW_ON_ERROR), 'application/json')
            ->post($url);
    }
}
