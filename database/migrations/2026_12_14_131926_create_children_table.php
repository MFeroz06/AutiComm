<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->constrained('parents_guardians', 'user_id')->cascadeOnDelete();
            $table->string('mykid_number', 20)->nullable();
            $table->string('full_name');
            $table->date('date_of_birth');
            $table->string('gender', 20);
            $table->string('nationality', 50)->default('Malaysian');
            $table->string('education_category', 100)->nullable();
            $table->text('correspondence_address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('postcode', 10)->nullable();
            $table->string('state', 100)->nullable();
            $table->text('medical_condition')->nullable();
            $table->string('language_preference', 50)->default('English');
            $table->string('bppoku_status', 30)->default('Pending');
            $table->enum('screening_status', ['Not Screened', 'Low Risk', 'Medium Risk', 'High Risk'])->default('Not Screened');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};