<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ivr_flows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->json('flow_data'); // Stores the IVR flow structure
            $table->string('entry_point')->nullable(); // DID or extension that triggers this flow
            $table->boolean('is_active')->default(true);
            $table->string('language', 10)->default('en');
            $table->integer('timeout_seconds')->default(10);
            $table->integer('max_attempts')->default(3);
            $table->timestamps();
            
            $table->index(['organization_id', 'is_active']);
            $table->index('entry_point');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ivr_flows');
    }
};