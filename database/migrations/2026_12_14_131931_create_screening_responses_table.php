<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screening_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screening_id')->constrained('screenings')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->enum('answer', ['Yes', 'No']);
            $table->unsignedTinyInteger('item_score')->default(0);
            $table->timestamps();

            $table->unique(['screening_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screening_responses');
    }
};