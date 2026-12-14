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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('book_id')->constrained('books');
            $table->foreignId('receive_facility_id')->constrained('facilities');
            $table->foreignId('book_item_id')->nullable()->constrained('book_items');
            $table->dateTime('reserved_at');
            $table->dateTime('notified_at')->nullable();
            $table->dateTime('received_at')->nullable();
            $table->index(['book_id', 'reserved_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
