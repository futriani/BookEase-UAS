
@extends('layout.mahasiswa')

@section('title', 'Keranjang Peminjaman')

@section('subtitle', 'Kelola buku pilihan sebelum mengajukan peminjaman')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4>Keranjang Peminjaman</h4>
        <p class="text-muted">
            Periksa kembali buku yang ingin kamu pinjam.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Jumlah buku --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <p class="text-muted mb-1">Total Buku Dipilih</p>
            <h3 class="fw-bold mb-0">{{ $bukus->count() }} Buku</h3>
        </div>
    </div>

    @forelse ($bukus as $buku)

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">

                <div class="row align-items-center">

                    {{-- Informasi buku --}}
                    <div class="col-md-8">

                        <h5 class="fw-bold">
                            {{ $buku->judul }}
                        </h5>

                        <p class="text-muted mb-1">
                            Penulis: {{ $buku->penulis }}
                        </p>

                        <p class="text-muted mb-1">
                            Penerbit: {{ $buku->penerbit }}
                        </p>

                        <p class="mb-0">
                            Stok tersedia:
                            <strong>{{ $buku->stok }}</strong>
                        </p>

                    </div>

                    {{-- Hapus buku --}}
                    <div class="col-md-4 mt-3 mt-md-0">

                        <form action="{{ route('mahasiswa.keranjang.hapus', $buku->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger w-100"
                                    onclick="return confirm('Hapus buku dari keranjang?')">

                                <i class="bi bi-trash"></i>
                                Hapus Buku

                            </button>
                        </form>

                    </div>

                </div>

            </div>
        </div>

    @empty

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">

                <i class="bi bi-cart-x text-secondary"
                   style="font-size: 55px;"></i>

                <h5 class="mt-3">Keranjang Masih Kosong</h5>

                <p class="text-muted">
                    Belum ada buku yang kamu pilih untuk dipinjam.
                </p>

                <a href="{{ route('mahasiswa.katalog') }}"
                   class="btn btn-primary">

                    <i class="bi bi-book"></i>
                    Jelajahi Katalog Buku

                </a>

            </div>
        </div>

    @endforelse

    {{-- Tombol checkout --}}
    @if ($bukus->isNotEmpty())

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body d-flex justify-content-between
                        align-items-center flex-wrap gap-3">

                <div>
                    <h6 class="fw-bold mb-1">
                        Siap Mengajukan Peminjaman?
                    </h6>

                    <small class="text-muted">
                        Pastikan semua buku pilihan sudah sesuai.
                    </small>
                </div>

                <form action="{{ route('mahasiswa.keranjang.checkout') }}"
                      method="POST"
                      onsubmit="return confirm('Ajukan peminjaman semua buku dalam keranjang?')">

                    @csrf

                    <button type="submit" class="btn btn-primary">

                        <i class="bi bi-check-circle"></i>
                        Ajukan Semua Peminjaman

                    </button>

                </form>

            </div>
        </div>

    @endif

</div>

@endsection
