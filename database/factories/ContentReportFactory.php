<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ContentReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContentReport>
 */
final class ContentReportFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reporter_id' => User::factory(),
            'reported_user_id' => User::factory(),
            'analysis_id' => null,
            'comment_id' => null,
            'reason' => 'Spam ou golpe',
        ];
    }
}
