<?php

namespace App\Http\Controllers;
use App\Models\Kategori;                        // Menghubungkan Model Kategori agar Controller dapat mengakses tabel kategori
use Illuminate\Http\Request;                    // Menghubungkan Request untuk mengambil input dari pengguna

class KategoriController extends Controller
{
    /**
     * Menampilkan seluruh data kategori dari database.
     */
    public function index(Request $request)
    {
        $kategoris = Kategori::withCount('buku')                // Mengambil data kategori sekaligus menghitung jumlah buku        
        ->when($request->search, function ($query, $search) {       // Melakukan pencarian jika admin memasukkan kata kunci
            $query->where('nama', 'like', "%{$search}%");           // Mencari kategori berdasarkan nama
        })
        ->orderBy('nama')
        ->paginate(10);

    return view('admin.kategori.index', compact('kategoris'));
    }

    /**
     *  // Memanggil halaman form tambah kategori
     */
    public function create()
    {
         return view('admin.kategori.create');
    }

    /**
     * Menyimpan kategori baru ke dalam database.
     */
    public function store(Request $request)
    {
        // memeriksa dan validasi data yang dimasukin admin
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
        ]);

        //menyimpan dta kategori baru ke tabel kategori
        Kategori::create($validated);

        // Mengarahkan admin kembali ke halaman Data Kategori
        // sekaligus menampilkan pesan bahwa data berhasil disimpan
    return redirect()
        ->route('admin.kategori.index')
        ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu kategori tertentu.
     */
    public function show(string $id)
    {
        // Mengambil data kategori berdasarkan ID dari database
    $kategori = Kategori::findOrFail($id);

    // Mengirim data kategori ke halaman detail kategori
    return view('admin.kategori.show', compact('kategori'));
    }

    /**
     * EDIT
     * Menampilkan formulir untuk mengubah data kategori.
     */
    public function edit(string $id)
    {
        // Mengambil data kategori berdasarkan ID dari database
        $kategori = Kategori::findOrFail($id);

        // Mengirim data kategori ke halaman form edit
        return view('admin.kategori.edit', compact('kategori'));
    }

    /**
     * UPDATE
     * Memperbarui data kategori yang sudah ada.
     */
    public function update(Request $request, string $id)
    {
        //ambil data kategori berdasarkan ID dari databse
        $kategori = Kategori::findOrFail($id);

        // Memeriksa dan validasi data kategori yang diubah admin
    $validated = $request->validate([
        'nama' => 'required|string|max:100',
    ]);

    // Memperbarui data kategori berdasarkan hasil validasi
    $kategori->update($validated);

    // Mengarahkan admin kembali ke halaman Data Kategori
    // sekaligus menampilkan pesan bahwa data berhasil diperbarui
    return redirect()
        ->route('admin.kategori.index')
        ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * DELETE (DESTROY)
     * Menghapus kategori dari database.
     */
    public function destroy(string $id)
    {
        // Mengambil data kategori berdasarkan ID dari database
        $kategori = Kategori::findOrFail($id);

        // Menghapus data kategori dari database
        $kategori->delete();

        // Mengarahkan admin kembali ke halaman Data Kategori
        // sekaligus menampilkan pesan bahwa data berhasil dihapus
        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
