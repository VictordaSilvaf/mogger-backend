<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AppVersionPolicy;
use Illuminate\Database\Seeder;

final class AppVersionPolicySeeder extends Seeder
{
    public function run(): void
    {
        AppVersionPolicy::query()->firstOrCreate(
            ['id' => 1],
            [
                'min_version' => '1.0.0',
                'latest_version' => '1.0.0',
                'force_update' => false,
                'message' => null,
            ],
        );
    }
}
