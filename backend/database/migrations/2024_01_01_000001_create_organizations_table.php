<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('domain')->unique();
            $table->json('settings')->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('subscription_plan', ['trial', 'basic', 'professional', 'enterprise'])->default('trial');
            $table->timestamp('subscription_expires_at')->nullable();
            $table->timestamps();
            
            $table->index(['domain', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};