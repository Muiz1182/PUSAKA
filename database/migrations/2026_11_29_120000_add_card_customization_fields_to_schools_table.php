<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('card_header_line_1')->nullable()->default('KARTU PESERTA ASESMEN SUMATIF');
            $table->string('card_header_line_2')->nullable()->default('AKHIR SEMESTER GANJIL');
            $table->string('card_school_name')->nullable()->default('SMP NEGERI 9');
            $table->string('card_school_address')->nullable()->default('Jl. Cokroaminoto 11 Kanigaran');
            $table->string('card_logo_url')->nullable()->default('/storage/logos/logo_smpn9.png');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn([
                'card_header_line_1',
                'card_header_line_2',
                'card_school_name',
                'card_school_address',
                'card_logo_url',
            ]);
        });
    }
};
