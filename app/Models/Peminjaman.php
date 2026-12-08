<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'tanggal_pinjam',
        'status',
    ];

    // Satu peminjaman dimiliki oleh satu pengguna
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Satu peminjaman memiliki banyak detail buku
    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'peminjaman_id');
    }
}
