<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('qris_code')->nullable()->after('approval_code');
            $table->timestamp('qris_expires_at')->nullable()->after('qris_code');
            $table->timestamp('paid_at')->nullable()->after('qris_expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['qris_code', 'qris_expires_at', 'paid_at']);
        });
    }
};
