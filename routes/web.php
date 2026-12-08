
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

// Halaman utama yang dapat diakses semua pengunjung
Route::get('/', function () {
    return view('welcome');
});

// Route untuk pengguna yang udah login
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

    // Pengaturan profil buat semua pengguna login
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

        // Route untuk pengelolaan kategori buku
        Route::resource('kategori', KategoriController::class)
            ->except(['show']);

        // CRUD Data Buku
        Route::resource('buku', BukuController::class)
            ->except(['show']);
        
        // Route untuk menampilkan data mahasiswa
        Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
            ->name('mahasiswa.index');

    });

// Route khusus MAHASISWA
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('mahasiswa.dashboard');
        })->name('dashboard');

    });

require __DIR__.'/auth.php';
