<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_schedule_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_id')->constrained();
            $table->date('invoice_date');
            $table->date('due_date');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('penalty_amount', 15, 2)->default(0)->comment='Denda keterlambatan');
            $table->decimal('total_amount', 15, 2);
            $table->string('status', 20)->default('SUBMITTED')->comment='SUBMITTED,VERIFIED,APPROVED,PAID,REJECTED,CANCELLED');
            $table->date('paid_at')->nullable();
            $table->string('payment_reference', 50)->nullable()->comment='Nomor bukti bayar/transfer');
            $table->string('document_path', 500)->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_invoices');
    }
};
