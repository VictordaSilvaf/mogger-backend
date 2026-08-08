<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ProfileVisibility;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreProfileRequest extends FormRequest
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
            'username' => ['required', 'string', 'regex:/^[a-zA-Z0-9_]{3,24}$/'],
            'display_name' => ['sometimes', 'nullable', 'string', 'max:80'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:280'],
            'default_visibility' => ['sometimes', Rule::enum(ProfileVisibility::class)],
            'is_public_profile' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.required' => 'A username is required.',
            'username.regex' => 'The username must be 3-24 characters and contain only letters, numbers, and underscores.',
            'display_name.max' => 'The display name may not be greater than 80 characters.',
            'bio.max' => 'The bio may not be greater than 280 characters.',
        ];
    }
}
