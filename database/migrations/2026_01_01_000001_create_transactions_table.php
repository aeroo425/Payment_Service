<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique(); // e.g. TRX-20240115-0001
            $table->unsignedBigInteger('cart_id')->nullable(); // ref ke cart-service
            $table->string('cashier_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->enum('payment_method', ['CASH', 'TRANSFER']);
            $table->enum('status', ['pending', 'lunas', 'batal'])->default('pending');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->decimal('amount_paid', 15, 2)->default(0);
            $table->decimal('change', 15, 2)->default(0); // kembalian, hanya untuk CASH
            $table->text('notes')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('payment_method');
            $table->index('cart_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
