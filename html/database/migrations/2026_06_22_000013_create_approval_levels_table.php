<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_levels', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('level_order')->comment='Urutan level approval (1=terendah)';
            $table->string('approver_role', 30)->comment='Role penyetuju: PPK, PEJABAT_PENGADAAN, POKJA, BENDAHARA, DIREKSI';
            $table->decimal('min_amount', 15, 2)->nullable()->comment='Nilai minimum yang memerlukan approval ini');
            $table->decimal('max_amount', 15, 2)->nullable()->comment='Nilai maximum untuk level ini');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_levels');
    }
};
