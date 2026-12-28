<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slot_locks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('court_id')->constrained('courts')->cascadeOnDelete();
            $table->date('booking_date');
            $table->integer('slot_hour');
            $table->string('locked_by', 64);
            $table->dateTime('expires_at');
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['court_id', 'booking_date', 'slot_hour'], 'uq_slot_lock');
            $table->index('expires_at', 'idx_lock_expires');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slot_locks');
    }
};
