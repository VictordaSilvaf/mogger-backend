<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Horizon\Horizon;

final class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Horizon::auth(fn (): bool => $this->app->isLocal());
    }
}
