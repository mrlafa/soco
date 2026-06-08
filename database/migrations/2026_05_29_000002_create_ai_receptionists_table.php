<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_receptionists', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_id')->constrained('ai_receptionist_businesses')->cascadeOnDelete();
            $table->string('name')->default('Ava');
            $table->string('voice')->default('openai_alloy');
            $table->string('language')->default('en');
            $table->text('greeting_message');
            $table->enum('tone_style', ['professional', 'friendly', 'luxury', 'casual', 'medical', 'real_estate', 'ecommerce', 'service_business'])->default('professional');
            $table->longText('call_script')->nullable();
            $table->json('business_hours')->nullable();
            $table->string('after_hours_behavior')->default('take_message');
            $table->json('emergency_keywords')->nullable();
            $table->boolean('take_messages')->default(true);
            $table->boolean('transfer_enabled')->default(false);
            $table->string('call_transfer_number')->nullable();
            $table->boolean('sms_notifications_enabled')->default(true);
            $table->string('sms_notification_number')->nullable();
            $table->json('email_summary_recipients')->nullable();
            $table->boolean('appointment_scheduling_enabled')->default(false);
            $table->boolean('call_recording_enabled')->default(false);
            $table->unsignedSmallInteger('data_retention_days')->default(365);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_receptionists');
    }
};
