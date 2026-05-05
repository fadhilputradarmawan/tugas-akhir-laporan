<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permintaans', function (Blueprint $table) {
            $table->text('keperluan')->nullable()->after('jumlah');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE permintaans MODIFY COLUMN status ENUM('pending','verified','approved','rejected','ready_pickup') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE permintaans MODIFY COLUMN status ENUM('pending','verified','approved','rejected') NOT NULL DEFAULT 'pending'");
        }

        Schema::table('permintaans', function (Blueprint $table) {
            $table->dropColumn('keperluan');
        });
    }
};
