<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_analyses', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 32)->default('pending_upload');
            $table->string('source', 16);
            $table->string('storage_key')->nullable();
            $table->string('content_type')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->unsignedBigInteger('file_size_bytes')->nullable();
            $table->text('error_message')->nullable();
            $table->string('visibility', 16)->default('private');
            $table->timestamp('posted_at')->nullable();
            $table->uuid('challenge_id')->nullable()->index();
            $table->integer('priority')->default(0);
            $table->string('title', 80)->nullable();
            $table->string('thumbnail_sm_path')->nullable();
            $table->string('thumbnail_md_path')->nullable();
            $table->string('thumbnail_lg_path')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['visibility', 'status', 'posted_at']);
            $table->index(['status', 'priority', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_analyses');
    }
};
