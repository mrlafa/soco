<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_chat_widgets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_id')->constrained('ai_receptionist_businesses')->cascadeOnDelete();
            $table->string('brand_color')->default('#2563eb');
            $table->string('greeting')->default('Hi, how can we help today?');
            $table->boolean('lead_capture_enabled')->default(true);
            $table->string('embed_key')->unique();
            $table->timestamps();
        });

        Schema::create('ai_chat_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_id')->constrained('ai_receptionist_businesses')->cascadeOnDelete();
            $table->string('session_id');
            $table->enum('role', ['visitor', 'assistant', 'system']);
            $table->longText('message');
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['business_id', 'session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_chat_messages');
        Schema::dropIfExists('ai_chat_widgets');
    }
};
