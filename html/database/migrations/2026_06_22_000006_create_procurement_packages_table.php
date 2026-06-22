<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procurement_packages', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique()->comment='Kode paket, misal: PBJ/2026/001/PL';
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->foreignId('procurement_category_id')->constrained();
            $table->foreignId('procurement_method_id')->constrained();
            $table->foreignId('organizational_unit_id')->constrained();
            $table->foreignId('ppk_official_id')->constrained('officials');
            $table->foreignId('pejabat_pengadaan_official_id')->nullable()->constrained('officials');
            $table->decimal('pagu_amount', 15, 2)->comment='Nilai PAGU anggaran';
            $table->decimal('estimated_amount', 15, 2)->nullable()->comment='Nilai estimasi/HPS';
            $table->decimal('contract_amount', 15, 2)->nullable()->comment='Nilai kontrak setelah evaluasi';
            $table->string('status', 30)->default('DRAFT')->comment='DRAFT,SUBMITTED,PENDING_APPROVAL,APPROVED,ACTIVE,IN_PROGRESS,COMPLETED,CANCELLED,REJECTED';
            $table->string('compliance_status', 20)->nullable()->comment='PASS,WARNING,BLOCKED';
            $table->text('compliance_notes')->nullable();
            $table->unsignedTinyInteger('workflow_progress')->default(0)->comment='Persentase progress workflow';
            $table->unsignedSmallInteger('fiscal_year');
            $table->date('planned_start_date')->nullable();
            $table->date('planned_end_date')->nullable();
            $table->date('actual_start_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->foreignId('workflow_definition_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurement_packages');
    }
};