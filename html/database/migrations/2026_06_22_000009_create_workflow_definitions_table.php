<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workflow_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->foreignId('procurement_method_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('workflow_step_definitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_definition_id')->constrained()->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sequence')->comment='Urutan step';
            $table->string('assignee_role', 30)->comment='Role yang ditugaskan: PPK, PEJABAT_PENGADAAN, POKJA, BENDAHARA, REVIEWER';
            $table->json('checklist')->nullable()->comment='Daftar checklist yang harus diselesaikan';
            $table->json('required_documents')->nullable()->comment='Array document_type_id yang wajib';
            $table->boolean('is_skippable')->default(false);
            $table->unsignedSmallInteger('sla_days')->nullable()->comment='Batas waktu dalam hari';
            $table->timestamps();

            $table->unique(['workflow_definition_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_step_definitions');
        Schema::dropIfExists('workflow_definitions');
    }
};