<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::inRandomOrder()->value('id'),

            'judul' => fake()->randomElement([
                'Jejak',
                'Kisah',
                'Senja di',
                'Rahasia',
                'Panduan Wisata'
            ]) . ' ' . fake()->city(),

            'penulis' => fake()->name(),

            'penerbit' => fake()->randomElement([
                'Gramedia',
                'Erlangga',
                'Mizan',
                'Bentang Pustaka',
                'Andi Offset'
            ]),

            'tahun_terbit' => fake()->numberBetween(2000, 2025),

            'stok' => fake()->numberBetween(0, 15),

            'gambar' => null,

            'deskripsi' => fake()->sentence(),
        ];
    }
}
