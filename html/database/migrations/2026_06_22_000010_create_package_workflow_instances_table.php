<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_workflow_instances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('workflow_definition_id')->constrained();
            $table->string('status', 20)->default('ACTIVE')->comment='ACTIVE,COMPLETED,CANCELLED';
            $table->unsignedTinyInteger('progress')->default(0);
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('package_step_instances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_workflow_instance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('workflow_step_definition_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->unsignedSmallInteger('sequence');
            $table->string('status', 20)->default('LOCKED')->comment='LOCKED,UNLOCKED,IN_PROGRESS,COMPLETED,SKIPPED';
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->json('checklist_completed')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_step_instances');
        Schema::dropIfExists('package_workflow_instances');
    }
};