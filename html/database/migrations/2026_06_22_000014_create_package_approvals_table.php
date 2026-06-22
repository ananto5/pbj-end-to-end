<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('approval_level_id')->constrained();
            $table->foreignId('step_instance_id')->nullable()->constrained('package_step_instances')->nullOnDelete();
            $table->string('status', 20)->default('PENDING')->comment='PENDING,APPROVED,REJECTED,RETURNED');
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('comments')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['procurement_package_id', 'approval_level_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_approvals');
    }
};
