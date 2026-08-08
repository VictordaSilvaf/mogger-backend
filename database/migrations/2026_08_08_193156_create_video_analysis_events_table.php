<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_analysis_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('analysis_id')->constrained('video_analyses')->cascadeOnDelete();
            $table->string('step');
            $table->json('detail');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['analysis_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_analysis_events');
    }
};
