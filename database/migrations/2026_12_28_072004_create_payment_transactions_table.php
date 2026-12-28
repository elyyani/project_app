<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('transaction_ref', 64)->unique();
            $table->enum('payment_type', ['FULL_ONLINE'])->default('FULL_ONLINE');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method', 50);
            $table->dateTime('paid_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
