<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table): void {
            $table->unsignedInteger('total_aura')->default(0)->after('aura_tier');
            $table->unsignedInteger('measurements')->default(0)->after('total_aura');
            $table->string('best_tier_id', 32)->nullable()->after('measurements');
            $table->unsignedInteger('streak_days')->default(0)->after('best_tier_id');
            $table->date('last_measure_date')->nullable()->after('streak_days');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table): void {
            $table->dropColumn([
                'total_aura',
                'measurements',
                'best_tier_id',
                'streak_days',
                'last_measure_date',
            ]);
        });
    }
};
