<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('header_line_1')->nullable()->default('PEMERINTAH DAERAH PROVINSI JAWA BARAT');
            $table->string('header_line_2')->nullable()->default('DINAS PENDIDIKAN KOTA BANDUNG');
            $table->string('logo_left_url')->nullable();
            $table->string('logo_right_url')->nullable();
            $table->boolean('show_logo_left')->default(true);
            $table->boolean('show_logo_right')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn([
                'header_line_1',
                'header_line_2',
                'logo_left_url',
                'logo_right_url',
                'show_logo_left',
                'show_logo_right',
            ]);
        });
    }
};
