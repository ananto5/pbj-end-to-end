<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_package_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('item_number')->comment='Nomor urut item';
            $table->string('name', 255)->comment='Uraian barang/jasa';
            $table->text('specification')->nullable();
            $table->decimal('quantity', 12, 2);
            $table->string('unit', 30)->comment='Satuan (unit, paket, ls, dll)';
            $table->decimal('unit_price', 15, 2)->nullable()->comment='Harga satuan (estimasi)';
            $table->decimal('total_price', 15, 2)->nullable();
            $table->decimal('negotiated_price', 15, 2)->nullable()->comment='Harga setelah negosiasi';
            $table->string('cp_code', 30)->nullable()->comment='Kode CP (Cost Plan)';
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['procurement_package_id', 'item_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_items');
    }
};