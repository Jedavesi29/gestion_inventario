<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facturas', function (Blueprint $table): void {
            $table->char('payment_status', 1)->default('N')->after('qr_hash');
            $table->dateTime('paid_at')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('facturas', function (Blueprint $table): void {
            $table->dropColumn(['payment_status', 'paid_at']);
        });
    }
};