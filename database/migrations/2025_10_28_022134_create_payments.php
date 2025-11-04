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
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('invoice_id');
            $table->uuid('tenant_id');
            $table->enum('payment_method', ['qris', 'va_bca', 'va_mandiri', 'va_bni', 'gopay', 'ovo', 'dana', 'bank_transfer', 'cash', 'credit_card']);
            $table->decimal('amount', 12, 2);
            $table->string('payment_gateway_id', 255)->nullable();
            $table->string('payment_gateway_reference', 255)->nullable();
            $table->enum('payment_status', ['pending', 'success', 'failed', 'expired', 'cancelled']);
            $table->timestamp('paid_at')->nullable();
            $table->enum('verification_method', ['auto', 'manual']);
            $table->uuid('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('receipt_url')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('invoice_id')->references('id')->on('invoices')->onDelete('cascade');
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
