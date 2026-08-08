<?php

declare(strict_types=1);

use App\Domain\Health\Http\Health;
use Illuminate\Support\Facades\Route;

Route::get('/health', Health::class);
