<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('dashboard_filter_periode')->default('bulan')->after('role');
            $table->date('dashboard_filter_tanggal_dari')->nullable()->after('dashboard_filter_periode');
            $table->date('dashboard_filter_tanggal_sampai')->nullable()->after('dashboard_filter_tanggal_dari');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'dashboard_filter_periode',
                'dashboard_filter_tanggal_dari',
                'dashboard_filter_tanggal_sampai',
            ]);
        });
    }
};
