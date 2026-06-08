<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_call_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_id')->constrained('ai_receptionist_businesses')->cascadeOnDelete();
            $table->string('twilio_call_sid')->unique();
            $table->string('from_number');
            $table->string('to_number');
            $table->string('caller_name')->nullable();
            $table->string('caller_email')->nullable();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->enum('status', ['ringing', 'in_progress', 'completed', 'failed', 'missed', 'transferred'])->default('ringing');
            $table->enum('intent', ['sales', 'support', 'appointment', 'pricing', 'hours_location', 'urgent', 'spam', 'unknown'])->default('unknown');
            $table->unsignedTinyInteger('lead_score')->default(0);
            $table->longText('summary')->nullable();
            $table->longText('transcript')->nullable();
            $table->string('recording_url')->nullable();
            $table->string('language')->default('en');
            $table->string('sentiment')->nullable();
            $table->json('action_items')->nullable();
            $table->longText('suggested_follow_up')->nullable();
            $table->boolean('notification_sent')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_call_logs');
    }
};
