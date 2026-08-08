<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class SignVideoUrlsRequest extends FormRequest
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
            'analysis_ids' => ['required', 'array', 'max:40'],
            'analysis_ids.*' => ['required', 'uuid'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'analysis_ids.required' => 'Analysis ids are required.',
            'analysis_ids.max' => 'You may request at most 40 signed URLs.',
            'analysis_ids.*.uuid' => 'Each analysis id must be a valid UUID.',
        ];
    }
}
