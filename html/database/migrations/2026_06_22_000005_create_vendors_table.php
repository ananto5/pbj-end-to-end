<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 200);
            $table->string('trade_name', 150)->nullable();
            $table->string('npwp', 30)->unique()->comment('Nomor Pokok Wajib Pajak');
 $table->string('nib', 30)->nullable()->unique()->comment('Nomor Induk Berusaha');
            $table->string('siup_number', 50)->nullable()->comment('Nomor SIUP');
            $table->string('nib_number', 50)->nullable()->comment('Nomor NIB');
            $table->string('vendor_type', 20)->default('company')->comment('company=badan_usaha, individual=perorangan');
            $table->text('address')->nullable();
            $table->string('city', 50)->nullable();
            $table->string('province', 50)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('website', 150)->nullable();
            $table->string('contact_person', 100)->nullable();
            $table->string('contact_phone', 20)->nullable();
            $table->string('contact_email', 100)->nullable();
            $table->string('bank_name', 50)->nullable();
            $table->string('bank_branch', 50)->nullable();
            $table->string('account_number', 30)->nullable();
            $table->string('account_name', 100)->nullable();
            $table->json('business_fields')->nullable()->comment='Bidang usaha (KBLI)';
            $table->string('classification', 20)->nullable()->comment='small=kecil, medium=menengah, large=besar';
            $table->boolean('is_blacklisted')->default(false);
            $table->text('blacklist_reason')->nullable();
            $table->date('blacklist_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};