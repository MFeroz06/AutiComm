<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('screening_responses', function (Blueprint $table) {
            $table->id('responseID');
            $table->foreignId('screeningID')->constrained('screenings', 'screeningID')->cascadeOnDelete();
            $table->foreignId('questionID')->constrained('questions', 'questionID')->cascadeOnDelete();
            $table->enum('answer', ['Yes', 'No']);
            $table->unsignedTinyInteger('itemScore')->default(0);
            $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('screening_responses');
    }
};
