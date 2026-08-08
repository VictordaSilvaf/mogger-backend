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
            $table->foreign('challenge_id')->references('id')->on('challenges')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('video_analyses', function (Blueprint $table): void {
            $table->dropForeign(['challenge_id']);
        });
    }
};
