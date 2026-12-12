<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id(); // id detail peminjaman (primary key, auto increment)

            $table->foreignId('peminjaman_id')              // Kolom relasi ke tabel peminjaman
                  ->constrained('peminjaman')               // Menghubungkan ke kolom id tabel peminjaman
                  ->restrictOnDelete();                     // Mencegah transaksi dihapus jika masih memiliki detail

            $table->foreignId('buku_id')            // Kolom relasi ke tabel buku
                  ->constrained('buku')             // ini untuk Menghubungkan ke kolom id tabel buku
                  ->restrictOnDelete();             // Mencegah buku dihapus jika masih tercatat dalam detail peminjaman

            $table->date('tanggal_jatuh_tempo')->nullable();        // Batas waktu pengembalian (diisi setelah disetujui)
            $table->date('tanggal_kembali')->nullable();            // Tanggal buku dikembalikan (boleh kosong)

            $table->string('status', 20)->default('Menunggu');      // Status detail peminjaman (default: Menunggu)

            $table->unsignedTinyInteger('jumlah_perpanjangan')->default(0); // Jumlah perpanjangan (maksimal 1 kali)
            $table->dateTime('diperpanjang_pada')->nullable();      // Waktu perpanjangan dilakukan (boleh kosong)

            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman'); // Menghapus tabel detail peminjaman
    }
};