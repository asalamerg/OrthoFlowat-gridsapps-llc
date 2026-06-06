<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDentalBillingTables extends Migration
{
    public function up()
    {
        // ── dental_invoices ──────────────────────────────────────────────
        // Named dental_invoices to avoid collision with the existing
        // school/license invoices table already in the database.
        Schema::create('dental_invoices', function (Blueprint $table) {
            $table->id();

            // Auto-generated: INV-2026-0001
            $table->string('invoice_number', 50)->unique();

            $table->foreignId('patient_id')
                  ->constrained('patients')
                  ->onDelete('restrict'); // Never delete a patient with invoices

            // Linked appointment (optional)
            $table->foreignId('appointment_id')
                  ->nullable()
                  ->constrained('appointments')
                  ->onDelete('set null');

            // Financials — all stored as decimal to avoid float rounding errors
            $table->decimal('subtotal',       10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('tax_amount',      10, 2)->default(0);
            $table->decimal('total',           10, 2)->default(0);
            $table->decimal('paid_amount',     10, 2)->default(0);

            // Invoice lifecycle
            $table->enum('status', [
                'draft',
                'issued',
                'partially_paid',
                'paid',
                'cancelled',
            ])->default('draft');

            $table->string('currency', 10)->default('ILS');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();

            // Who created this invoice?
            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('admins')
                  ->onDelete('set null');

            $table->softDeletes();
            $table->timestamps();

            $table->index('patient_id', 'idx_dinv_patient');
            $table->index('status',     'idx_dinv_status');
        });

        // ── dental_invoice_items — line items ────────────────────────────
        Schema::create('dental_invoice_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dental_invoice_id')
                  ->constrained('dental_invoices')
                  ->onDelete('cascade');

            // The dental service this line item refers to (optional)
            $table->foreignId('service_id')
                  ->nullable()
                  ->constrained('services')
                  ->onDelete('set null');

            $table->string('description', 500); // Free text description of the treatment
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('discount',   10, 2)->default(0);
            $table->decimal('total',      10, 2); // (unit_price * quantity) - discount

            $table->timestamps();
        });

        // ── dental_payments — payment records ────────────────────────────
        Schema::create('dental_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dental_invoice_id')
                  ->constrained('dental_invoices')
                  ->onDelete('cascade');

            $table->decimal('amount', 10, 2);
            $table->date('payment_date');

            $table->enum('method', [
                'cash',
                'card',
                'bank_transfer',
                'insurance',
                'online',
            ])->default('cash');

            // Transaction reference / receipt number
            $table->string('reference', 255)->nullable();
            $table->text('notes')->nullable();

            // Who recorded this payment?
            $table->foreignId('received_by')
                  ->nullable()
                  ->constrained('admins')
                  ->onDelete('set null');

            $table->timestamps();

            $table->index('dental_invoice_id', 'idx_dpay_invoice');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dental_payments');
        Schema::dropIfExists('dental_invoice_items');
        Schema::dropIfExists('dental_invoices');
    }
}
