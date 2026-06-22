<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('evaluation_criteria_id')->constrained();
            $table->decimal('score', 8, 2)->nullable();
            $table->string('grade', 10)->nullable()->comment='A,B,C,D atau PASS/FAIL');
            $table->text('justification')->nullable();
            $table->foreignId('evaluated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('evaluated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['procurement_package_id', 'vendor_id', 'evaluation_criteria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_evaluations');
    }
};
