<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_peminjaman', function (Blueprint $table) {

            // Status permohonan perpanjangan.
            $table->string('status_perpanjangan', 20)
                  ->nullable()
                  ->after('diperpanjang_pada');

            // Waktu mahasiswa mengajukan perpanjangan.
            $table->dateTime('tanggal_pengajuan_perpanjangan')
                  ->nullable()
                  ->after('status_perpanjangan');

        });
    }

    public function down(): void
    {
        Schema::table('detail_peminjaman', function (Blueprint $table) {

            $table->dropColumn([
                'status_perpanjangan',
                'tanggal_pengajuan_perpanjangan',
            ]);

        });
    }
};