<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parents_guardians', function (Blueprint $table) {
            $table->foreignId('user_id')->primary()->constrained('users')->cascadeOnDelete();
            $table->string('mykad_passport_number', 20)->nullable();
            $table->string('full_name');
            $table->string('nationality', 50)->default('Malaysian');
            $table->string('relationship', 50)->nullable();
            $table->string('occupation', 100)->nullable();
            $table->string('salary_range', 50)->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('permanent_postcode', 10)->nullable();
            $table->string('permanent_city', 100)->nullable();
            $table->string('permanent_state', 100)->nullable();
            $table->text('correspondence_address')->nullable();
            $table->string('postcode', 10)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('mobile_no', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parents_guardians');
    }
};