<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_appointments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_id')->constrained('ai_receptionist_businesses')->cascadeOnDelete();
            $table->foreignId('call_log_id')->nullable()->constrained('ai_call_logs')->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->string('service')->nullable();
            $table->dateTime('starts_at');
            $table->unsignedSmallInteger('duration_minutes')->default(30);
            $table->unsignedSmallInteger('buffer_minutes')->default(10);
            $table->enum('status', ['scheduled', 'confirmed', 'rescheduled', 'cancelled', 'completed'])->default('scheduled');
            $table->string('google_calendar_event_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_appointments');
    }
};
