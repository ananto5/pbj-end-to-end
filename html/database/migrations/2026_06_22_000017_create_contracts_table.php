<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number', 50)->unique();
            $table->foreignId('procurement_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained();
            $table->date('contract_date');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('contract_value', 15, 2);
            $table->string('status', 20)->default('DRAFT')->comment='DRAFT,ACTIVE,COMPLETED,TERMINATED,SUSPENDED');
            $table->string('document_path', 500)->nullable()->comment='Path file kontrak';
            $table->foreignId('signed_by_official')->nullable()->constrained('officials')->nullOnDelete();
            $table->foreignId('signed_by_vendor')->nullable();
            $table->text('vendor_signer_name')->nullable();
            $table->text('vendor_signer_position')->nullable();
            $table->text('scope_of_work')->nullable();
            $table->text('terms_conditions')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
