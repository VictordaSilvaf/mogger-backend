<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_comments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('analysis_id')->constrained('video_analyses')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('body', 500);
            $table->uuid('parent_id')->nullable();
            $table->unsignedInteger('like_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['analysis_id', 'created_at']);
            $table->index('parent_id');
        });

        Schema::table('post_comments', function (Blueprint $table): void {
            $table->foreign('parent_id')->references('id')->on('post_comments')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_comments');
    }
};
