<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

final class StoreReportRequest extends FormRequest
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
            'reason' => ['required', 'string', 'min:3', 'max:500'],
            'reported_user_id' => ['sometimes', 'nullable', 'uuid'],
            'analysis_id' => ['sometimes', 'nullable', 'uuid'],
            'comment_id' => ['sometimes', 'nullable', 'uuid'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reason.required' => 'A report reason is required.',
            'reason.min' => 'The reason must be at least 3 characters.',
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->input('reported_user_id') === null
                    && $this->input('analysis_id') === null
                    && $this->input('comment_id') === null) {
                    $validator->errors()->add(
                        'reported_user_id',
                        'A report must include a user, analysis, or comment.',
                    );
                }
            },
        ];
    }
}
