<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $table->string('invitation_status', 20)->default('INVITED')->comment='INVITED,ACCEPTED,DECLINED';
            $table->date('invitation_date')->nullable();
            $table->boolean('is_winner')->default(false);
            $table->decimal('offered_amount', 15, 2)->nullable()->comment='Nilai penawaran';
            $table->decimal('negotiated_amount', 15, 2)->nullable()->comment='Nilai negosiasi';
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['procurement_package_id', 'vendor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_vendors');
    }
};