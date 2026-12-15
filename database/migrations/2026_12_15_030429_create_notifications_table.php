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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notificationID');
            $table->unsignedBigInteger('parentID'); // Connects to Module 1 parents_guardians
            $table->foreignId('alertID')->nullable()->constrained('emergency_alerts', 'alertID')->nullOnDelete();
            $table->foreignId('screeningID')->nullable()->constrained('screenings', 'screeningID')->nullOnDelete();
            $table->text('message');
            $table->dateTime('createdDateTime');
            $table->enum('deliveryStatus', ['Pending', 'Sent', 'Failed'])->default('Sent');
            $table->boolean('isRead')->default(false);
            $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
