<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan seluruh pengajuan peminjaman.
     */
    public function index()
    {
        $peminjamans = Peminjaman::with([
            'user',
            'detailPeminjaman.buku'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'admin.peminjaman.index',
            compact('peminjamans')
        );
    }

    /**
     * Menyetujui pengajuan peminjaman.
     */
    public function setujui($id)
    {
        $hasil = DB::transaction(function () use ($id) {

            $peminjaman = Peminjaman::with('detailPeminjaman')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($peminjaman->status !== 'Menunggu') {
                return false;
            }

            $details = $peminjaman->detailPeminjaman;

            if ($details->isEmpty()) {
                return false;
            }

            // Memeriksa ketersediaan stok seluruh buku.
            foreach ($details as $detail) {

                $buku = Buku::whereKey($detail->buku_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($buku->stok < 1) {
                    return false;
                }
            }

            // Mengurangi stok dan menentukan jatuh tempo.
            foreach ($details as $detail) {

                $buku = Buku::whereKey($detail->buku_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $buku->decrement('stok');

                $detail->update([
                    'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
                    'status' => 'Disetujui',
                ]);
            }

            $peminjaman->update([
                'status' => 'Disetujui',
            ]);

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Pengajuan tidak dapat disetujui. Periksa status dan stok buku.'
            );
        }

        return back()->with(
            'success',
            'Pengajuan peminjaman berhasil disetujui.'
        );
    }

    /**
     * Menolak pengajuan peminjaman.
     */
    public function tolak($id)
    {
        $hasil = DB::transaction(function () use ($id) {

            $peminjaman = Peminjaman::with('detailPeminjaman')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($peminjaman->status !== 'Menunggu') {
                return false;
            }

            $peminjaman->update([
                'status' => 'Ditolak',
            ]);

            $peminjaman->detailPeminjaman()->update([
                'status' => 'Ditolak',
            ]);

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Pengajuan sudah diproses atau tidak dapat ditolak.'
            );
        }

        return back()->with(
            'success',
            'Pengajuan peminjaman berhasil ditolak.'
        );
    }

    /**
     * Memproses pengembalian buku.
     */
    /**
     * Menampilkan daftar buku yang sedang dipinjam.
     */
    public function pengembalian()
    {
        $peminjamans = Peminjaman::with([
            'user',
            'detailPeminjaman' => function ($query) {
                $query->where('status', 'Disetujui')
                    ->with('buku');
            }
        ])
        ->whereHas('detailPeminjaman', function ($query) {
            $query->where('status', 'Disetujui');
        })
        ->latest()
        ->paginate(10);

        return view(
            'admin.peminjaman.pengembalian',
            compact('peminjamans')
        );
    }
    public function kembalikan($id)
    {
        $hasil = DB::transaction(function () use ($id) {

            // Mengambil detail peminjaman dan menguncinya.
            $detail = DetailPeminjaman::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Buku hanya dapat dikembalikan jika sudah disetujui.
            if ($detail->status !== 'Disetujui') {
                return false;
            }

            // Mengunci data buku.
            $buku = Buku::whereKey($detail->buku_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mencatat tanggal dan status pengembalian.
            $detail->update([
                'tanggal_kembali' => now()->toDateString(),
                'status' => 'Dikembalikan',
            ]);

            // Menambahkan stok buku kembali.
            $buku->increment('stok');

            // Memeriksa apakah seluruh buku dalam transaksi
            // sudah dikembalikan.
            $belumDikembalikan = DetailPeminjaman::where(
                'peminjaman_id',
                $detail->peminjaman_id
            )
            ->where('status', '!=', 'Dikembalikan')
            ->exists();

            // Jika seluruh buku sudah dikembalikan,
            // ubah status transaksi menjadi Selesai.
            if (!$belumDikembalikan) {

                Peminjaman::whereKey($detail->peminjaman_id)
                    ->update([
                        'status' => 'Selesai',
                    ]);
            }

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Buku tidak dapat dikembalikan. Periksa status peminjaman.'
            );
        }

        return back()->with(
            'success',
            'Buku berhasil dikembalikan. Stok buku telah diperbarui.'
        );
    }

    /**
 * Menampilkan daftar pengajuan perpanjangan.
 */
public function perpanjangan()
{
    $details = DetailPeminjaman::with([
        'peminjaman.user',
        'buku'
    ])
    ->where('status_perpanjangan', 'Menunggu')
    ->latest()
    ->paginate(10);

    return view(
        'admin.peminjaman.perpanjangan',
        compact('details')
    );
}


/**
 * Menyetujui pengajuan perpanjangan.
 */
public function setujuiPerpanjangan($id)
{
    $hasil = DB::transaction(function () use ($id) {

        $detail = DetailPeminjaman::lockForUpdate()
            ->findOrFail($id);

        // Memastikan pengajuan masih menunggu.
        if (
            $detail->status_perpanjangan !== 'Menunggu' ||
            $detail->status !== 'Disetujui' ||
            $detail->tanggal_kembali !== null ||
            $detail->jumlah_perpanjangan >= 1 ||
            !$detail->tanggal_jatuh_tempo
        ) {
            return false;
        }

        // Menambahkan masa peminjaman 7 hari
        // dari tanggal jatuh tempo sebelumnya.
        $tanggalBaru = $detail->tanggal_jatuh_tempo
            ->copy()
            ->addDays(7);

        $detail->update([
            'tanggal_jatuh_tempo' => $tanggalBaru,
            'jumlah_perpanjangan' => $detail->jumlah_perpanjangan + 1,
            'diperpanjang_pada' => now(),
            'status_perpanjangan' => 'Disetujui',
        ]);

        return true;
    });

    if (!$hasil) {
        return back()->with(
            'error',
            'Pengajuan perpanjangan tidak dapat disetujui.'
        );
    }

    return back()->with(
        'success',
        'Perpanjangan berhasil disetujui. Jatuh tempo bertambah 7 hari.'
    );
}


/**
 * Menolak pengajuan perpanjangan.
 */
public function tolakPerpanjangan($id)
{
    $hasil = DB::transaction(function () use ($id) {

        $detail = DetailPeminjaman::lockForUpdate()
            ->findOrFail($id);

        if (
            $detail->status_perpanjangan !== 'Menunggu'
        ) {
            return false;
        }

        $detail->update([
            'status_perpanjangan' => 'Ditolak',
        ]);

        return true;
    });

    if (!$hasil) {
        return back()->with(
            'error',
            'Pengajuan sudah diproses atau tidak dapat ditolak.'
        );
    }

    return back()->with(
        'success',
        'Pengajuan perpanjangan berhasil ditolak.'
    );
}
}