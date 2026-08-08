<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_analysis_results', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('analysis_id')->unique()->constrained('video_analyses')->cascadeOnDelete();
            $table->string('tier_id', 32);
            $table->unsignedInteger('score');
            $table->json('metrics');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_analysis_results');
    }
};
