<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('jenis_kartu')->nullable()->after('payment_method');
            $table->string('nomor_kartu')->nullable()->after('jenis_kartu');
            $table->string('nama_pemilik_kartu')->nullable()->after('nomor_kartu');
            $table->string('bank_edc')->nullable()->after('nama_pemilik_kartu');
            $table->string('merchant_id')->nullable()->after('bank_edc');
            $table->string('approval_code')->nullable()->after('merchant_id');
        });

        DB::statement("ALTER TABLE payments MODIFY COLUMN payment_method ENUM('transfer', 'cash', 'qris', 'edc') DEFAULT 'transfer'");
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['jenis_kartu', 'nomor_kartu', 'nama_pemilik_kartu', 'bank_edc', 'merchant_id', 'approval_code']);
        });

        DB::statement("ALTER TABLE payments MODIFY COLUMN payment_method ENUM('transfer', 'cash', 'qris') DEFAULT 'transfer'");
    }
};
