<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->foreignId('parent_id')->constrained('parents_guardians', 'user_id')->cascadeOnDelete();
            $table->timestamp('screening_datetime')->useCurrent();
            $table->enum('screening_status', ['Incomplete', 'Completed'])->default('Incomplete');
            $table->unsignedTinyInteger('total_score')->nullable();
            $table->enum('risk_level', ['Low Risk', 'Medium Risk', 'High Risk'])->nullable();
            $table->text('clinical_remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screenings');
    }
};