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
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('uuid')->primary();

            // Foreign Key linking to Clients UUID
            $table->foreignUuid('client_id')->constrained('clients', 'uuid')->cascadeOnDelete();

            $table->string('invoice_number')->unique(); // INV-2026-0001
            $table->date('issue_date');
            $table->date('due_date');

            $table->enum('status', ['draft', 'sent', 'paid', 'cancelled'])->default('draft');

            // Currency handling
            $table->string('currency_code', 3)->default('SAR');

            // Financials (Important: use decimal for precision)
            $table->decimal('sub_total', 15, 2)->default(0);
            $table->decimal('tax_rate', 5, 2)->default(15.00); // 15% VAT
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
