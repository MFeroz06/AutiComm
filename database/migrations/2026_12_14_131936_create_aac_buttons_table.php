<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aac_buttons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('parents_guardians', 'user_id')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('aac_categories')->cascadeOnDelete();
            $table->string('button_label', 20);
            $table->string('image_path');
            $table->string('audio_path')->nullable();
            $table->boolean('is_emergency')->default(false);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aac_buttons');
    }
};