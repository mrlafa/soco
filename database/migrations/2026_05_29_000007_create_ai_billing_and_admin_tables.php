<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_subscription_plans', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedInteger('price_cents');
            $table->string('stripe_price_id')->nullable();
            $table->unsignedInteger('monthly_call_minutes');
            $table->unsignedSmallInteger('receptionists');
            $table->unsignedInteger('sms_notifications');
            $table->boolean('website_chat')->default(true);
            $table->boolean('appointment_scheduling')->default(true);
            $table->boolean('outbound_calls')->default(false);
            $table->unsignedSmallInteger('team_members')->default(1);
            $table->timestamps();
        });

        Schema::create('ai_business_subscriptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_id')->constrained('ai_receptionist_businesses')->cascadeOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained('ai_subscription_plans')->nullOnDelete();
            $table->string('stripe_customer_id')->nullable();
            $table->string('stripe_subscription_id')->nullable();
            $table->enum('status', ['trialing', 'active', 'past_due', 'cancelled', 'incomplete'])->default('trialing');
            $table->dateTime('trial_ends_at')->nullable();
            $table->dateTime('current_period_ends_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_admin_audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('admin_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_admin_audit_logs');
        Schema::dropIfExists('ai_business_subscriptions');
        Schema::dropIfExists('ai_subscription_plans');
    }
};
