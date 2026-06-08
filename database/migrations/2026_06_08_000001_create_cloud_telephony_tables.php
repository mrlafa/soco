<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telephony_workspaces', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('business_phone')->nullable();
            $table->string('country')->default('NP');
            $table->string('timezone')->default('Asia/Kathmandu');
            $table->json('enabled_products')->nullable();
            $table->timestamps();
        });

        Schema::create('telephony_numbers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained('telephony_workspaces')->cascadeOnDelete();
            $table->string('phone_number');
            $table->enum('type', ['ivr', 'sms', 'whatsapp', 'sip_trunk', 'voice_broadcast'])->default('ivr');
            $table->enum('status', ['pending', 'active', 'suspended', 'released'])->default('pending');
            $table->string('provider_sid')->nullable();
            $table->json('routing_config')->nullable();
            $table->timestamps();
        });

        Schema::create('ivr_menus', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained('telephony_workspaces')->cascadeOnDelete();
            $table->string('name');
            $table->text('welcome_prompt');
            $table->text('after_hours_prompt')->nullable();
            $table->string('language')->default('en');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ivr_menu_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ivr_menu_id')->constrained('ivr_menus')->cascadeOnDelete();
            $table->unsignedTinyInteger('digit');
            $table->string('label');
            $table->enum('action', ['transfer', 'voicemail', 'submenu', 'play_message', 'queue', 'hangup']);
            $table->string('target')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('telephony_extensions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained('telephony_workspaces')->cascadeOnDelete();
            $table->string('extension_number');
            $table->string('name');
            $table->string('forward_to')->nullable();
            $table->boolean('voicemail_enabled')->default(true);
            $table->boolean('three_way_calling_enabled')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('voicemail_boxes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained('telephony_workspaces')->cascadeOnDelete();
            $table->foreignId('extension_id')->nullable()->constrained('telephony_extensions')->nullOnDelete();
            $table->string('name');
            $table->string('notification_email')->nullable();
            $table->string('notification_phone')->nullable();
            $table->timestamps();
        });

        Schema::create('telephony_campaigns', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained('telephony_workspaces')->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['voice_broadcast', 'smart_dialer', 'bulk_sms', 'whatsapp']);
            $table->enum('status', ['draft', 'scheduled', 'running', 'paused', 'completed', 'failed'])->default('draft');
            $table->text('message')->nullable();
            $table->string('audio_url')->nullable();
            $table->dateTime('scheduled_at')->nullable();
            $table->unsignedInteger('max_concurrent_calls')->default(10);
            $table->timestamps();
        });

        Schema::create('telephony_contacts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained('telephony_workspaces')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('phone_number');
            $table->string('email')->nullable();
            $table->string('company')->nullable();
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        Schema::create('telephony_campaign_contacts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('campaign_id')->constrained('telephony_campaigns')->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained('telephony_contacts')->cascadeOnDelete();
            $table->enum('status', ['pending', 'queued', 'contacted', 'answered', 'failed', 'opted_out'])->default('pending');
            $table->dateTime('last_attempted_at')->nullable();
            $table->timestamps();
            $table->unique(['campaign_id', 'contact_id']);
        });

        Schema::create('telephony_call_tags', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained('telephony_workspaces')->cascadeOnDelete();
            $table->string('name');
            $table->string('color')->default('#2563eb');
            $table->timestamps();
        });

        Schema::create('telephony_call_notes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained('telephony_workspaces')->cascadeOnDelete();
            $table->foreignId('call_log_id')->nullable()->constrained('ai_call_logs')->nullOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('telephony_contacts')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->longText('note');
            $table->timestamps();
        });

        Schema::create('telephony_call_note_tag', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('call_note_id')->constrained('telephony_call_notes')->cascadeOnDelete();
            $table->foreignId('call_tag_id')->constrained('telephony_call_tags')->cascadeOnDelete();
            $table->unique(['call_note_id', 'call_tag_id']);
        });

        Schema::create('telephony_message_templates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained('telephony_workspaces')->cascadeOnDelete();
            $table->enum('channel', ['sms', 'whatsapp', 'voice']);
            $table->string('name');
            $table->longText('body');
            $table->json('variables')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('telephony_notification_rules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained('telephony_workspaces')->cascadeOnDelete();
            $table->string('name');
            $table->enum('event', ['missed_call', 'voicemail', 'campaign_completed', 'urgent_call', 'new_contact', 'call_tagged']);
            $table->enum('channel', ['email', 'sms', 'webhook']);
            $table->string('destination');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telephony_notification_rules');
        Schema::dropIfExists('telephony_message_templates');
        Schema::dropIfExists('telephony_call_note_tag');
        Schema::dropIfExists('telephony_call_notes');
        Schema::dropIfExists('telephony_call_tags');
        Schema::dropIfExists('telephony_campaign_contacts');
        Schema::dropIfExists('telephony_contacts');
        Schema::dropIfExists('telephony_campaigns');
        Schema::dropIfExists('voicemail_boxes');
        Schema::dropIfExists('telephony_extensions');
        Schema::dropIfExists('ivr_menu_options');
        Schema::dropIfExists('ivr_menus');
        Schema::dropIfExists('telephony_numbers');
        Schema::dropIfExists('telephony_workspaces');
    }
};
