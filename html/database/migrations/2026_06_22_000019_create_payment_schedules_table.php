<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->string('milestone_name', 150)->comment='Tahap pembayaran (termin 1, termin 2, dll)';
            $table->unsignedSmallInteger('sequence');
            $table->decimal('percentage', 5, 2)->comment='Persen dari nilai kontrak');
            $table->decimal('amount', 15, 2);
            $table->date('planned_date')->nullable();
            $table->date('actual_date')->nullable();
            $table->string('status', 20)->default('SCHEDULED')->comment='SCHEDULED,INVOICED,PAID,OVERDUE');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_schedules');
    }
};
