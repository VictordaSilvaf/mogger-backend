<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('challenge_entries', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('challenge_id')->constrained('challenges')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('analysis_id')->unique()->constrained('video_analyses')->cascadeOnDelete();
            $table->unsignedInteger('score');
            $table->string('tier_id', 32)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['challenge_id', 'user_id']);
            $table->index(['challenge_id', 'score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenge_entries');
    }
};
