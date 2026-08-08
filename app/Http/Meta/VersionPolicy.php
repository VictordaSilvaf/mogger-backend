<?php

declare(strict_types=1);

namespace App\Http\Meta;

use App\Http\Resources\VersionPolicyResource;
use App\Models\AppVersionPolicy;

final class VersionPolicy
{
    public function __invoke(): VersionPolicyResource
    {
        $policy = AppVersionPolicy::query()->latest('id')->first();

        if ($policy === null) {
            $policy = new AppVersionPolicy([
                'min_version' => '0.0.0',
                'latest_version' => '0.0.0',
                'force_update' => false,
                'message' => null,
            ]);
        }

        return VersionPolicyResource::make($policy);
    }
}
