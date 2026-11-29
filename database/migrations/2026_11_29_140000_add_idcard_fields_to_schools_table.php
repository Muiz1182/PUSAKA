<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('idcard_header_line_1')->nullable()->default('PANITIA ASESMEN SUMATIF');
            $table->string('idcard_school_name')->nullable()->default('SMP NEGERI 9');
            $table->string('idcard_sub_title')->nullable()->default('TAHUN AJARAN 2026/2027');
            $table->string('idcard_logo_url')->nullable()->default('/storage/logos/logo_smpn9.png');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn([
                'idcard_header_line_1',
                'idcard_school_name',
                'idcard_sub_title',
                'idcard_logo_url',
            ]);
        });
    }
};
