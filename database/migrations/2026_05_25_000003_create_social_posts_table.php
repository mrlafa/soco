<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_posts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->string('platform');
            $table->string('content_type');
            $table->string('topic')->nullable();
            $table->text('hook')->nullable();
            $table->longText('caption')->nullable();
            $table->text('cta')->nullable();
            $table->text('hashtags')->nullable();
            $table->longText('image_prompt')->nullable();
            $table->longText('video_prompt')->nullable();
            $table->text('target_audience')->nullable();
            $table->text('lead_magnet')->nullable();
            $table->enum('status', ['draft', 'review', 'approved', 'scheduled', 'published', 'failed'])->default('draft');
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->string('published_url')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_posts');
    }
};
