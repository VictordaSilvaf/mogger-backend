<?php

declare(strict_types=1);

use App\Http\Webhooks\RevenueCat;
use Illuminate\Support\Facades\Route;

Route::post('/revenuecat', RevenueCat::class);
