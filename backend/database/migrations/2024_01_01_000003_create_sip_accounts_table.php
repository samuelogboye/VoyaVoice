<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sip_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('username');
            $table->string('password');
            $table->string('display_name')->nullable();
            $table->string('contact')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('codec_preferences')->nullable();
            $table->integer('call_limit')->default(1);
            $table->timestamp('last_registration')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            
            $table->unique(['organization_id', 'username']);
            $table->index(['organization_id', 'is_active']);
            $table->index('last_registration');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sip_accounts');
    }
};