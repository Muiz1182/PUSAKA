<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('label_header_line_1')->nullable()->default('NOMOR MEJA');
            $table->string('label_header_line_2')->nullable()->default('SUMATIF AKHIR SEMESTER GANJIL');
            $table->string('label_school_name')->nullable()->default('SMP NEGERI 9');
            $table->string('label_school_address')->nullable()->default('Jl. Cokroaminoto 11 Kanigaran');
            $table->string('label_city_date')->nullable()->default('Probolinggo, 4 Desember 2025');
            $table->string('label_signer_title')->nullable()->default('Kepala SMPN 9');
            $table->string('label_signer_name')->nullable()->default('Qamaruddin, S.Pd.I.,M.Pd.I');
            $table->string('label_signer_nip')->nullable()->default('196909112006041004');
            $table->string('label_logo_url')->nullable()->default('/storage/logos/logo_smpn9.png');
            $table->string('label_stamp_url')->nullable()->default('/storage/logos/stamp_sample.png');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn([
                'label_header_line_1',
                'label_header_line_2',
                'label_school_name',
                'label_school_address',
                'label_city_date',
                'label_signer_title',
                'label_signer_name',
                'label_signer_nip',
                'label_logo_url',
                'label_stamp_url',
            ]);
        });
    }
};
