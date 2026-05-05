<?php

use App\Models\Permintaan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permintaans', function (Blueprint $table) {
            $table->boolean('requires_atasan_approval')->default(false)->after('status');
            $table->string('atasan_approval_reason', 40)->nullable()->after('requires_atasan_approval');
        });

        DB::table('permintaans')
            ->where('jumlah', '>', Permintaan::ATASAN_APPROVAL_THRESHOLD)
            ->update([
                'requires_atasan_approval' => true,
                'atasan_approval_reason' => Permintaan::ATASAN_REASON_JUMLAH,
            ]);
    }

    public function down(): void
    {
        Schema::table('permintaans', function (Blueprint $table) {
            $table->dropColumn(['requires_atasan_approval', 'atasan_approval_reason']);
        });
    }
};
