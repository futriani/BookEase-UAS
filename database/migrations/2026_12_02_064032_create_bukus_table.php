<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dijalankan saat: php artisan migrate
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();                           // id (primary key, auto increment)

            $table->foreignId('kategori_id')        // Kolom relasi ke tabel kategori
                  ->constrained('kategori')         // Menghubungkan ke kolom id tabel kategori
                  ->restrictOnDelete();             // Mencegah kategori dihapus jika masih digunakan

            $table->string('judul', 150);                // Judul buku (VARCHAR 150)
            $table->string('penulis', 100);              // Nama penulis (VARCHAR 100)
            $table->string('penerbit', 100);             // Nama penerbit (VARCHAR 100)
            $table->year('tahun_terbit');                // Tahun terbit buku (YEAR)
            $table->unsignedInteger('stok')->default(0); // Jumlah stok (bilangan bulat positif, default 0)
            $table->string('gambar')->nullable();        // Nama file gambar sampul (boleh kosong)
            $table->text('deskripsi')->nullable();       // Deskripsi buku (teks panjang, boleh kosong)

            $table->timestamps();                         // created_at & updated_at
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');                   // Menghapus tabel buku
    }
};