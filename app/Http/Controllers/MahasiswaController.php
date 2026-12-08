<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan seluruh data mahasiswa.
     */
    public function index(Request $request)
    {
        // Mengambil pengguna yang memiliki role mahasiswa
        $mahasiswas = User::where('role', 'mahasiswa')

            // Melakukan pencarian berdasarkan nama atau email
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })

            // Mengurutkan data dari yang terbaru
            ->latest()

            // Membatasi tampilan menjadi 10 data per halaman
            ->paginate(10);

        // Mengirim data mahasiswa ke halaman Data Mahasiswa
        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }
}
