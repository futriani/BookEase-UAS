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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();                           // id peminjaman (primary key, auto increment)
            $table->foreignId('user_id')            // Kolom relasi ke tabel users
                  ->constrained('users')            // Menghubungkan ke kolom id tabel users
                  ->restrictOnDelete();             // Mencegah user dihapus jika masih memiliki riwayat peminjaman

            $table->date('tanggal_pinjam')->nullable();             // Tanggal mulai peminjaman (boleh kosong saat menunggu persetujuan)
            $table->string('status', 20)->default('Menunggu');      // Status peminjaman (default: Menunggu)
            $table->timestamps();                                   // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');             // Menghapus tabel peminjaman
    }
};