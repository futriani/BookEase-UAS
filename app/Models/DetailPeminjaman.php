<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    use HasFactory;

    protected $table = 'detail_peminjaman';

    protected $fillable = [
        'peminjaman_id',
        'buku_id',
        'tanggal_jatuh_tempo',
        'tanggal_kembali',
        'status',
        'jumlah_perpanjangan',
        'diperpanjang_pada',
    ];

    // Mengatur tipe data saat mengambil data dari database
    protected function casts(): array
    {
        return [
            'tanggal_jatuh_tempo' => 'date',
            'tanggal_kembali' => 'date',
            'jumlah_perpanjangan' => 'integer',
            'diperpanjang_pada' => 'datetime',
        ];
    }

    // Setiap detail dimiliki oleh satu transaksi peminjaman
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    // Setiap detail mengacu pada satu buku
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}