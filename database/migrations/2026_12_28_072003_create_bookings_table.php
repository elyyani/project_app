<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 32)->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('court_id')->constrained('courts');
            $table->string('customer_name', 100);
            $table->string('phone_number', 30);
            $table->date('booking_date');
            $table->integer('slot_hour');
            $table->decimal('total_price', 10, 2);
            $table->decimal('paid_amount', 10, 2);
            $table->enum('status', ['SETTLED', 'CANCELLED'])->default('SETTLED');
            $table->timestamps();

            $table->unique(['court_id', 'booking_date', 'slot_hour', 'status'], 'uq_slot_booking');
            $table->index('booking_date', 'idx_booking_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
