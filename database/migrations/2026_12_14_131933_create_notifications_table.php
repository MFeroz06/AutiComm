<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->constrained('parents_guardians', 'user_id')->cascadeOnDelete();
            $table->foreignId('screening_id')->nullable()->constrained('screenings')->nullOnDelete();
            $table->foreignId('alert_id')->nullable()->constrained('emergency_alerts')->nullOnDelete();
            $table->text('message');
            $table->timestamp('created_datetime')->useCurrent();
            $table->enum('delivery_status', ['Pending', 'Delivered', 'Failed'])->default('Delivered');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};