<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\SubscriptionTier;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateSubscriptionRequest extends FormRequest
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
            'subscription_tier' => ['required', Rule::enum(SubscriptionTier::class)],
            'subscription_expires_at' => ['sometimes', 'nullable', 'date'],
            'revenuecat_app_user_id' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'subscription_tier.required' => 'A subscription tier is required.',
            'subscription_tier.Illuminate\Validation\Rules\Enum' => 'The subscription tier is invalid.',
        ];
    }
}
