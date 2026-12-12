<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mengambil kategori Novel
        $novel = Kategori::where('nama', 'Novel')->firstOrFail();

        // Mengambil kategori Pengembangan Diri
        $diri = Kategori::where('nama', 'Pengembangan Diri')->firstOrFail();

        // 1. Memasukkan tiga data buku secara manual

        Buku::create([
            'kategori_id' => $novel->id,
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'penerbit' => 'Bentang Pustaka',
            'tahun_terbit' => 2005,
            'stok' => 10,
            'gambar' => null,
            'deskripsi' => 'Novel tentang perjuangan pendidikan dan persahabatan.',
        ]);

        Buku::create([
            'kategori_id' => $novel->id,
            'judul' => 'Bumi Manusia',
            'penulis' => 'Pramoedya Ananta Toer',
            'penerbit' => 'Lentera Dipantara',
            'tahun_terbit' => 1980,
            'stok' => 4,
            'gambar' => null,
            'deskripsi' => 'Novel yang menceritakan kehidupan masyarakat pada masa kolonial.',
        ]);

        Buku::create([
            'kategori_id' => $diri->id,
            'judul' => 'Filosofi Teras',
            'penulis' => 'Henry Manampiring',
            'penerbit' => 'Kompas',
            'tahun_terbit' => 2018,
            'stok' => 0,
            'gambar' => null,
            'deskripsi' => 'Buku pengembangan diri yang membahas filosofi Stoisisme.',
        ]);

        // 2. Membuat 12 data buku secara otomatis
        Buku::factory()->count(12)->create();
    }
}
