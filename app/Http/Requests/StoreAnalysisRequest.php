<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ProfileVisibility;
use App\Enums\VideoSource;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreAnalysisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'source' => ['required', Rule::enum(VideoSource::class)],
            'duration_ms' => ['required', 'integer', 'min:1', 'max:60000'],
            'file_size_bytes' => ['required', 'integer', 'min:1', 'max:52428800'],
            'content_type' => ['required', 'string', Rule::in(['video/mp4', 'video/quicktime'])],
            'file_name' => ['required', 'string', 'max:255'],
            'visibility' => ['sometimes', Rule::enum(ProfileVisibility::class)],
            'challenge_id' => ['sometimes', 'nullable', 'uuid'],
            'title' => ['sometimes', 'nullable', 'string', 'max:80'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'source.required' => 'A video source is required.',
            'duration_ms.min' => 'The duration must be at least 1 millisecond.',
            'duration_ms.max' => 'The duration may not be greater than 60000 milliseconds.',
            'file_size_bytes.max' => 'The file may not be greater than 50MB.',
            'content_type.in' => 'The content type must be video/mp4 or video/quicktime.',
            'title.max' => 'The title may not be greater than 80 characters.',
            'challenge_id.uuid' => 'The challenge id must be a valid UUID.',
        ];
    }
}
