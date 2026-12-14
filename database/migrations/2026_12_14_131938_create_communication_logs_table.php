<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('communication_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->foreignId('button_id')->constrained('aac_buttons')->cascadeOnDelete();
            $table->date('log_date');
            $table->timestamp('timestamp')->useCurrent();
            $table->string('selected_card', 50);
            $table->string('emotion_tag', 50)->nullable();
            $table->unsignedInteger('usage_frequency')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communication_logs');
    }
};