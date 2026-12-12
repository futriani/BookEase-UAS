
@extends('layout.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container-fluid">

    {{-- Sambutan Admin --}}
    <div class="alert alert-primary border-0 shadow-sm p-4">

        <h4 class="fw-bold">
            Selamat Datang di BookEase!
        </h4>

        <p class="mb-2">
            Halo, {{ Auth::user()->name }}.
        </p>

        <p class="mb-0">
            Selamat bekerja! Kelola koleksi buku dan
            transaksi peminjaman perpustakaan melalui
            halaman administrasi BookEase.
        </p>

    </div>

    {{-- Ringkasan Akun Admin --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-person-circle me-2"></i>
                Informasi Akun Administrator
            </h5>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <strong>Nama Administrator</strong>
                    <p class="mb-0">
                        {{ Auth::user()->name }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Email</strong>
                    <p class="mb-0">
                        {{ Auth::user()->email }}
                    </p>
                </div>

                <div class="col-md-6">
                    <strong>Role</strong>
                    <p class="mb-0">
                        <span class="badge bg-success">
                            Administrator
                        </span>
                    </p>
                </div>

                <div class="col-md-6">
                    <strong>Status Akun</strong>
                    <p class="mb-0">
                        <span class="badge bg-primary">
                            Aktif
                        </span>
                    </p>
                </div>

            </div>

        </div>

    </div>

    {{-- Menu Pengelolaan --}}
    <h5 class="fw-bold mb-3">
        Menu Pengelolaan BookEase
    </h5>

    <div class="row g-3">

        {{-- Data Buku --}}
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <i class="bi bi-book text-primary"
                       style="font-size: 35px;"></i>

                    <h6 class="fw-bold mt-3">
                        Data Buku
                    </h6>

                    <p class="text-muted small">
                        Kelola koleksi buku perpustakaan.
                    </p>

                    <a href="{{ route('admin.buku.index') }}"
                       class="btn btn-primary btn-sm">
                        Kelola Buku
                    </a>

                </div>

            </div>

        </div>

        {{-- Data Kategori --}}
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <i class="bi bi-tags text-primary"
                       style="font-size: 35px;"></i>

                    <h6 class="fw-bold mt-3">
                        Data Kategori
                    </h6>

                    <p class="text-muted small">
                        Kelola kategori koleksi buku.
                    </p>

                    <a href="{{ route('admin.kategori.index') }}"
                       class="btn btn-primary btn-sm">
                        Kelola Kategori
                    </a>

                </div>

            </div>

        </div>

        {{-- Data Mahasiswa --}}
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <i class="bi bi-people text-primary"
                       style="font-size: 35px;"></i>

                    <h6 class="fw-bold mt-3">
                        Data Mahasiswa
                    </h6>

                    <p class="text-muted small">
                        Lihat mahasiswa yang terdaftar.
                    </p>

                    <a href="{{ route('admin.mahasiswa.index') }}"
                       class="btn btn-primary btn-sm">
                        Kelola Mahasiswa
                    </a>

                </div>

            </div>

        </div>

        {{-- Data Peminjaman --}}
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <i class="bi bi-journal-check text-primary"
                       style="font-size: 35px;"></i>

                    <h6 class="fw-bold mt-3">
                        Data Peminjaman
                    </h6>

                    <p class="text-muted small">
                        Periksa dan proses pengajuan peminjaman.
                    </p>

                    <a href="{{ route('admin.peminjaman.index') }}"
                       class="btn btn-primary btn-sm">
                        Kelola Peminjaman
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
