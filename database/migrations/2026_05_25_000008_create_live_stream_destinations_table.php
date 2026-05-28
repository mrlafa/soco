<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_stream_destinations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('live_stream_id')->constrained()->cascadeOnDelete();
            $table->foreignId('stream_destination_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['connected', 'streaming', 'error', 'disconnected'])->default('disconnected');
            $table->text('error_message')->nullable();
            $table->timestamps();
            $table->unique(['live_stream_id', 'stream_destination_id'], 'live_stream_destination_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_stream_destinations');
    }
};
