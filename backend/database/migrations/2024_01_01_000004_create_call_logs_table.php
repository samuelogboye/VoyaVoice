<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('call_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->foreignId('caller_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('callee_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('caller_sip_account_id')->nullable()->constrained('sip_accounts')->onDelete('set null');
            $table->foreignId('callee_sip_account_id')->nullable()->constrained('sip_accounts')->onDelete('set null');
            $table->string('call_id')->unique();
            $table->enum('direction', ['inbound', 'outbound', 'internal']);
            $table->enum('status', ['initiated', 'ringing', 'answered', 'busy', 'failed', 'cancelled', 'completed']);
            $table->timestamp('started_at');
            $table->timestamp('answered_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->integer('duration')->nullable(); // in seconds
            $table->string('recording_path')->nullable();
            $table->json('quality_metrics')->nullable();
            $table->string('disconnect_reason')->nullable();
            $table->timestamps();
            
            $table->index(['organization_id', 'started_at']);
            $table->index(['caller_sip_account_id', 'started_at']);
            $table->index(['callee_sip_account_id', 'started_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_logs');
    }
};