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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Customer relationship
            $table->foreignId('customer_id')
                ->constrained()
                ->restrictOnDelete();

            // Order information
            $table->string('order_number')->unique();
            $table->date('order_date');

            // Financial information
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            // Order status
            $table->string('status')->default('pending');

            // Additional information
            $table->text('notes')->nullable();

            $table->timestamps();

            // Indexes for filtering and reporting
            $table->index(['status', 'order_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
