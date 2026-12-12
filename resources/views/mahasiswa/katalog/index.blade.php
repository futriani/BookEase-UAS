
@extends('layout.mahasiswa')

@section('title', 'Katalog Buku')

@section('subtitle', 'Temukan buku yang ingin kamu baca')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h4>Katalog Buku</h4>
        <p class="text-muted">
            Jelajahi koleksi buku yang tersedia di perpustakaan BookEase.
        </p>
    </div>

    {{-- Form pencarian --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('mahasiswa.katalog') }}"
                  method="GET">

                <div class="row g-2">

                    <div class="col-md-10">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari judul atau nama penulis..."
                               value="{{ request('search') }}">

                    </div>

                    <div class="col-md-2">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>
                            Cari Buku

                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Informasi jumlah buku --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h5 class="mb-0">Koleksi Buku</h5>

        <span class="text-muted small">
            Menampilkan {{ $bukus->firstItem() ?? 0 }}
            - {{ $bukus->lastItem() ?? 0 }}
            dari {{ $bukus->total() }} buku
        </span>

    </div>

    {{-- Daftar buku --}}
    <div class="row g-4">

        @forelse ($bukus as $buku)

            <div class="col-sm-6 col-lg-4 col-xl-3">

                <div class="card h-100 border-0 shadow-sm">

                    {{-- Gambar sampul --}}
                    @if ($buku->gambar)

                        <img src="{{ asset('storage/' . $buku->gambar) }}"
                             class="card-img-top"
                             alt="{{ $buku->judul }}"
                             style="height: 220px; object-fit: cover;">

                    @else

                        <div class="bg-light d-flex align-items-center
                                    justify-content-center"
                             style="height: 220px;">

                            <i class="bi bi-book text-secondary"
                               style="font-size: 65px;"></i>

                        </div>

                    @endif

                    <div class="card-body d-flex flex-column">

                        {{-- Kategori --}}
                        <span class="badge bg-primary mb-2 align-self-start">
                            {{ $buku->kategori?->nama ?? 'Tanpa Kategori' }}
                        </span>

                        {{-- Judul --}}
                       <a href="{{ route('mahasiswa.katalog.detail', $buku->id) }}"
                            class="text-decoration-none text-dark">

                                <h6 class="fw-bold">
                                    {{ $buku->judul }}
                                </h6>

                        </a>

                        {{-- Penulis --}}
                        <p class="text-muted small mb-1">
                            Penulis: {{ $buku->penulis }}
                        </p>

                        {{-- Penerbit --}}
                        <p class="text-muted small mb-1">
                            Penerbit: {{ $buku->penerbit }}
                        </p>

                        {{-- Tahun terbit --}}
                        <p class="text-muted small mb-3">
                            Tahun: {{ $buku->tahun_terbit }}
                        </p>

                        {{-- Stok --}}
                        <div class="mt-auto">

                            @if ($buku->stok > 0)

                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i>
                                    Tersedia ({{ $buku->stok }})
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Stok Habis
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="card border-0 shadow-sm">

                    <div class="card-body text-center py-5">

                        <i class="bi bi-book"
                           style="font-size: 50px;"></i>

                        <h5 class="mt-3">
                            Buku Tidak Ditemukan
                        </h5>

                        <p class="text-muted">
                            Belum ada buku yang sesuai dengan pencarian kamu.
                        </p>

                        <a href="{{ route('mahasiswa.katalog') }}"
                           class="btn btn-outline-primary">

                            Reset Pencarian

                        </a>

                    </div>

                </div>

            </div>

        @endforelse

    </div>

   {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">

        {{ $bukus->withQueryString()->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection
