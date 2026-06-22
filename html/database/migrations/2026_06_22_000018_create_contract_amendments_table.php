<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contract_amendments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->string('amendment_number', 20)->comment='Nomor addendum (1,2,3...)');
            $table->date('amendment_date');
            $table->string('type', 20)->comment='VALUE_CHANGE,TIME_EXTENSION,SCOPE_CHANGE,TERMINATION');
            $table->text('description')->comment='Alasan/perubahan addendum');
            $table->decimal('previous_value', 15, 2)->nullable();
            $table->decimal('new_value', 15, 2)->nullable();
            $table->date('previous_end_date')->nullable();
            $table->date('new_end_date')->nullable();
            $table->string('document_path', 500)->nullable();
            $table->string('status', 20)->default('DRAFT')->comment='DRAFT,APPROVED,SIGNED');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['contract_id', 'amendment_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_amendments');
    }
};
