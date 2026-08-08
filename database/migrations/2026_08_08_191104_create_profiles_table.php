<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('username', 24);
            $table->string('username_normalized', 24)->unique();
            $table->string('display_name', 80)->nullable();
            $table->string('bio', 280)->nullable();
            $table->string('default_visibility', 16)->default('public');
            $table->boolean('is_public_profile')->default(true);
            $table->string('avatar_path')->nullable();
            $table->string('banner_path')->nullable();
            $table->unsignedInteger('xp')->default(0);
            $table->unsignedInteger('level')->default(1);
            $table->string('aura_tier', 32)->default('comum');
            $table->string('subscription_tier', 32)->default('free');
            $table->timestamp('subscription_expires_at')->nullable();
            $table->timestamps();

            $table->index('is_public_profile');
            $table->index('display_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
