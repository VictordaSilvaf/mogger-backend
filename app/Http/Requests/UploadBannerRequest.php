<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class UploadBannerRequest extends FormRequest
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
            'banner' => [
                'required',
                'file',
                'max:8192',
                'mimes:jpeg,jpg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'banner.required' => 'A banner image is required.',
            'banner.file' => 'The banner must be a file.',
            'banner.max' => 'The banner may not be greater than 8 MB.',
            'banner.mimes' => 'The banner must be a JPEG, PNG, or WebP image.',
            'banner.mimetypes' => 'The banner must be a JPEG, PNG, or WebP image.',
        ];
    }
}
