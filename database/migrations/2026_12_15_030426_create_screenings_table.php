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
        Schema::create('screenings', function (Blueprint $table) {
            $table->id('screeningID');
            $table->unsignedBigInteger('parentID'); // Connects to Module 1 parents_guardians
            $table->unsignedBigInteger('childID');  // Connects to Module 1 children
            $table->dateTime('screeningDateTime');
            $table->enum('screeningStatus', ['Incomplete', 'Completed'])->default('Incomplete');
            $table->unsignedTinyInteger('totalScore')->default(0);
            $table->enum('riskLevel', ['Low Risk', 'Medium Risk', 'High Risk'])->nullable();
            $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('screenings');
    }
};
