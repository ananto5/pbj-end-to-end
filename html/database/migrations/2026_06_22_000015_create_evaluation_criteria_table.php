<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('category', 30)->comment='administrasi, teknis, harga, kualifikasi';
            $table->decimal('weight', 5, 2)->default(0)->comment='Bobot dalam persen (0-100)');
            $table->string('scoring_method', 30)->default('SCORE')->comment='SCORE=nilai, PASS_FAIL=lulus/gagal, RANKING=peringkat');
            $table->unsignedSmallInteger('min_score')->nullable();
            $table->unsignedSmallInteger('max_score')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_criteria');
    }
};
