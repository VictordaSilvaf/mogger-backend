<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_analyses', function (Blueprint $table): void {
            $table->unsignedInteger('like_count')->default(0);
            $table->unsignedInteger('comment_count')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('video_analyses', function (Blueprint $table): void {
            $table->dropColumn(['like_count', 'comment_count']);
        });
    }
};
