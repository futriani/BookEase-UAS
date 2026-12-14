<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan seluruh data mahasiswa.
     */
    public function index(Request $request)
    {
        $mahasiswas = User::where('role', 'mahasiswa')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Menampilkan katalog buku.
     */
    public function katalog(Request $request)               //baris ini membuat fungsi katalog yang dapat menerima permintaan dari pengguna.
    {
        $bukus = Buku::with('kategori')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhere('penulis', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(8);

        return view('mahasiswa.katalog.index', compact('bukus'));
    }

    /**
     * Menampilkan detail buku.
     */
    public function detailBuku(Buku $buku)
    {
        $buku->load('kategori');

        return view('mahasiswa.katalog.detail', compact('buku'));
    }

    /**
     * Mengajukan peminjaman buku.
     */
    public function ajukanPeminjaman(Buku $buku)
    {
        $hasil = DB::transaction(function () use ($buku) {

            // Mengunci data buku selama transaksi.
            $buku = Buku::whereKey($buku->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa ketersediaan stok.
            if ($buku->stok <= 0) {
                return false;
            }

            // Membuat transaksi peminjaman.
            $peminjaman = Peminjaman::create([
                'user_id' => auth()->id(),
                'tanggal_pinjam' => now()->toDateString(),
                'status' => 'Menunggu',
            ]);

            // Menyimpan detail buku.
            DetailPeminjaman::create([
                'peminjaman_id' => $peminjaman->id,
                'buku_id' => $buku->id,
                'tanggal_jatuh_tempo' => null,
                'tanggal_kembali' => null,
                'status' => 'Menunggu',
                'jumlah_perpanjangan' => 0,
                'diperpanjang_pada' => null,
            ]);

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Maaf, stok buku sedang tidak tersedia.'
            );
        }

        return redirect()
            ->route('mahasiswa.katalog.detail', $buku->id)
            ->with(
                'success',
                'Pengajuan peminjaman berhasil dikirim. Silakan menunggu persetujuan admin.'
            );
    }

  
      // Menampilkan daftar peminjaman mahasiswa.
     
    public function peminjamanSaya()
    {
        $peminjamans = Peminjaman::with('detailPeminjaman.buku')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view(
            'mahasiswa.peminjaman.index',
            compact('peminjamans')
        );
    }

   
      // Mengajukan perpanjangan masa peminjaman buku.
    
    public function ajukanPerpanjangan($id)
    {
        $hasil = DB::transaction(function () use ($id) {

            // Mengambil detail peminjaman milik mahasiswa yang login.
            $detail = DetailPeminjaman::whereHas('peminjaman', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->lockForUpdate()
            ->findOrFail($id);

            // Memastikan buku sedang dipinjam.
            if (
                $detail->status !== 'Disetujui' ||
                $detail->tanggal_kembali !== null
            ) {
                return 'Buku tidak sedang dalam masa peminjaman.';
            }

            // Memastikan pengajuan dilakukan sebelum jatuh tempo.
            if (
                !$detail->tanggal_jatuh_tempo ||
                today()->greaterThanOrEqualTo($detail->tanggal_jatuh_tempo)
            ) {
                return 'Pengajuan hanya dapat dilakukan sebelum tanggal jatuh tempo.';
            }

            // Membatasi perpanjangan maksimal satu kali.
            if ($detail->jumlah_perpanjangan >= 1) {
                return 'Buku sudah pernah diperpanjang.';
            }

            // Memeriksa apakah masih ada pengajuan yang menunggu.
            if ($detail->status_perpanjangan === 'Menunggu') {
                return 'Pengajuan perpanjangan sedang menunggu persetujuan admin.';
            }

            // Menyimpan pengajuan perpanjangan.
            $detail->update([
                'status_perpanjangan' => 'Menunggu',
                'tanggal_pengajuan_perpanjangan' => now(),
            ]);

            return true;
        });

        if ($hasil !== true) {
            return back()->with('error', $hasil);
        }

        return back()->with(
            'success',
            'Pengajuan perpanjangan berhasil dikirim. Silakan menunggu persetujuan admin.'
        );
    }


    /**
 * Menampilkan keranjang peminjaman mahasiswa.
 */
public function keranjang()
{
    $ids = session()->get('keranjang_buku', []);

    $bukus = Buku::with('kategori')
        ->whereIn('id', $ids)
        ->get();

    return view('mahasiswa.keranjang.index', compact('bukus'));
}


/**
 * Menambahkan buku ke keranjang.
 */
public function tambahKeKeranjang(Buku $buku)
{
    if ($buku->stok <= 0) {
        return back()->with(
            'error',
            'Maaf, stok buku sedang tidak tersedia.'
        );
    }

    $keranjang = session()->get('keranjang_buku', []);

    if (!in_array($buku->id, $keranjang)) {
        $keranjang[] = $buku->id;
        session()->put('keranjang_buku', $keranjang);
    }

    return redirect()
        ->route('mahasiswa.keranjang.index')
        ->with('success', 'Buku berhasil ditambahkan ke keranjang.');
}


/**
 * Menghapus buku dari keranjang.
 */
public function hapusDariKeranjang(Buku $buku)
{
    $keranjang = session()->get('keranjang_buku', []);

    $keranjang = array_values(array_filter(
        $keranjang,
        fn ($id) => (int) $id !== (int) $buku->id
    ));

    session()->put('keranjang_buku', $keranjang);

    return back()->with(
        'success',
        'Buku berhasil dihapus dari keranjang.'
    );
}


/**
 * Mengajukan peminjaman beberapa buku sekaligus.
 */
public function checkout()
{
    $ids = array_values(array_unique(
        array_map('intval', session()->get('keranjang_buku', []))
    ));

    if (empty($ids)) {
        return back()->with(
            'error',
            'Keranjang peminjaman masih kosong.'
        );
    }

    $hasil = DB::transaction(function () use ($ids) {

        $bukus = Buku::whereIn('id', $ids)
            ->lockForUpdate()
            ->get();

        if ($bukus->count() !== count($ids)) {
            return false;
        }

        // Memeriksa stok seluruh buku.
        foreach ($bukus as $buku) {
            if ($buku->stok <= 0) {
                return false;
            }
        }

        // Membuat satu transaksi peminjaman.
        $peminjaman = Peminjaman::create([
            'user_id' => auth()->id(),
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'Menunggu',
        ]);

        // Menyimpan seluruh buku dalam satu transaksi.
        foreach ($bukus as $buku) {

            DetailPeminjaman::create([
                'peminjaman_id' => $peminjaman->id,
                'buku_id' => $buku->id,
                'tanggal_jatuh_tempo' => null,
                'tanggal_kembali' => null,
                'status' => 'Menunggu',
                'jumlah_perpanjangan' => 0,
                'diperpanjang_pada' => null,
            ]);
        }

        return true;
    });

    if (!$hasil) {
        return back()->with(
            'error',
            'Peminjaman gagal. Periksa kembali ketersediaan stok buku.'
        );
    }

    // Mengosongkan keranjang setelah pengajuan berhasil.
    session()->forget('keranjang_buku');

    return redirect()
        ->route('mahasiswa.peminjaman.saya')
        ->with(
            'success',
            'Pengajuan peminjaman berhasil dikirim. Silakan menunggu persetujuan admin.'
        );
}
   
      // Menampilkan riwayat peminjaman mahasiswa.
     
    public function riwayatPeminjaman()
    {
        $peminjamans = Peminjaman::with('detailPeminjaman.buku')
            ->where('user_id', auth()->id())
            ->whereNotIn('status', [
                'Menunggu',
                'Disetujui',
                'Sedang Dipinjam',
            ])
            ->latest()
            ->paginate(10);

        return view(
            'mahasiswa.riwayat.index',
            compact('peminjamans')
        );
    }
}
