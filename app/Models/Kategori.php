<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    // Menentukan nama tabel di database
    protected $table = 'kategori';

    // Kolom yang boleh diisi
    protected $fillable = ['nama',];

    // Satu kategori dapat memiliki banyak buku
    public function buku()
    {
        return $this->hasMany(Buku::class, 'kategori_id');
    }
}
