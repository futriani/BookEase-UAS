
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

// Halaman utama yang dapat diakses semua pengunjung
Route::get('/', function () {
    return view('welcome');
});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Mengarahkan pengguna berdasarkan role
    Route::get('/dashboard', function () {

        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'mahasiswa') {
            return redirect()->route('mahasiswa.dashboard');
        }

        abort(403);

    })->name('dashboard');

    // Pengaturan profil untuk semua pengguna login
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Route khusus ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Pengelolaan kategori buku
        Route::resource('kategori', KategoriController::class)
            ->except(['show']);

        // CRUD Data Buku
        Route::resource('buku', BukuController::class)
            ->except(['show']);

        // Data Mahasiswa
        Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
            ->name('mahasiswa.index');

        // Pengelolaan Peminjaman

            // Menampilkan seluruh pengajuan peminjaman
            Route::get('/peminjaman', [PeminjamanController::class, 'index'])
                ->name('peminjaman.index');

            // Menyetujui pengajuan peminjaman
            Route::post('/peminjaman/{id}/setujui', [PeminjamanController::class, 'setujui'])
                ->name('peminjaman.setujui');

            // Menolak pengajuan peminjaman
            Route::post('/peminjaman/{id}/tolak', [PeminjamanController::class, 'tolak'])
                ->name('peminjaman.tolak');


        // PENGELOLAAN PERPANJANGAN PEMINJAMAN

        // Menampilkan pengajuan perpanjangan
        Route::get('/perpanjangan', [PeminjamanController::class, 'perpanjangan'])
            ->name('perpanjangan.index');

        // Menyetujui perpanjangan
        Route::post('/perpanjangan/{id}/setujui', [PeminjamanController::class, 'setujuiPerpanjangan'])
            ->name('perpanjangan.setujui');

        // Menolak perpanjangan
        Route::post('/perpanjangan/{id}/tolak', [PeminjamanController::class, 'tolakPerpanjangan'])
            ->name('perpanjangan.tolak');


            // Memproses pengembalian buku
            Route::post('/peminjaman/detail/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])
                ->name('peminjaman.kembalikan');

            // Menampilkan halaman pengembalian buku
            Route::get('/pengembalian', [PeminjamanController::class, 'pengembalian'])
                ->name('pengembalian.index');

    });

    // Route khusus MAHASISWA
    Route::middleware(['auth', 'role:mahasiswa'])
        ->prefix('mahasiswa')
        ->name('mahasiswa.')
        ->group(function () {

        // Dashboard Mahasiswa
        Route::get('/dashboard', function () {
            return view('mahasiswa.dashboard');
        })->name('dashboard');

        // Menampilkan katalog buku
        Route::get('/katalog', [MahasiswaController::class, 'katalog'])
            ->name('katalog');
        
        // Menampilkan peminjaman milik mahasiswa
        Route::get('/peminjaman-saya', [MahasiswaController::class, 'peminjamanSaya'])
            ->name('peminjaman.saya');

        // Menampilkan riwayat peminjaman mahasiswa
        Route::get('/riwayat-peminjaman', [MahasiswaController::class, 'riwayatPeminjaman'])
            ->name('riwayat.index');

        // Menampilkan detail buku
        Route::get('/katalog/{buku}', [MahasiswaController::class, 'detailBuku'])
            ->name('katalog.detail');

        // Menampilkan keranjang peminjaman
        Route::get('/keranjang', [MahasiswaController::class, 'keranjang'])
            ->name('keranjang.index');

        // Checkout beberapa buku sekaligus
        Route::post('/keranjang/checkout', [MahasiswaController::class, 'checkout'])
            ->name('keranjang.checkout');

        // Menambahkan buku ke keranjang
        Route::post('/keranjang/{buku}', [MahasiswaController::class, 'tambahKeKeranjang'])
            ->name('keranjang.tambah');

        // Menghapus buku dari keranjang
        Route::delete('/keranjang/{buku}', [MahasiswaController::class, 'hapusDariKeranjang'])
            ->name('keranjang.hapus');
        
        // Mengajukan peminjaman buku
        Route::post('/peminjaman/{buku}', [MahasiswaController::class, 'ajukanPeminjaman'])
            ->name('peminjaman.ajukan');

        
        // Mengajukan perpanjangan masa peminjaman buku
        Route::post('/peminjaman/detail/{id}/perpanjang', [MahasiswaController::class, 'ajukanPerpanjangan'])
            ->name('peminjaman.perpanjang');

        

    });

require __DIR__.'/auth.php';
