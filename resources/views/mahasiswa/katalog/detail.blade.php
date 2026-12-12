
@extends('layout.mahasiswa')

@section('title', 'Detail Buku')

@section('subtitle', 'Informasi lengkap koleksi buku BookEase')

@section('content')

<div class="container-fluid">

    {{-- Tombol kembali dan keranjang --}}
    <div class="mb-4 d-flex justify-content-between flex-wrap gap-2">

        <a href="{{ route('mahasiswa.katalog') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali ke Katalog

        </a>

        <a href="{{ route('mahasiswa.keranjang.index') }}"
           class="btn btn-outline-primary">

            <i class="bi bi-cart3"></i>
            Lihat Keranjang
            ({{ count(session('keranjang_buku', [])) }})

        </a>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <div class="row g-4">

                {{-- Gambar sampul buku --}}
                <div class="col-md-4">

                    @if ($buku->gambar)

                        <img src="{{ asset('storage/' . $buku->gambar) }}"
                             alt="{{ $buku->judul }}"
                             class="img-fluid rounded shadow-sm"
                             style="width: 100%; max-height: 450px; object-fit: contain;">

                    @else

                        <div class="bg-light rounded d-flex
                                    align-items-center justify-content-center"
                             style="height: 350px;">

                            <i class="bi bi-book text-secondary"
                               style="font-size: 100px;"></i>

                        </div>

                    @endif

                </div>

                {{-- Informasi buku --}}
                <div class="col-md-8">

                    <span class="badge bg-primary mb-3">
                        {{ $buku->kategori?->nama ?? 'Tanpa Kategori' }}
                    </span>

                    <h3 class="fw-bold mb-3">
                        {{ $buku->judul }}
                    </h3>

                    <table class="table table-borderless">

                        <tr>
                            <th width="150">Penulis</th>
                            <td>: {{ $buku->penulis }}</td>
                        </tr>

                        <tr>
                            <th>Penerbit</th>
                            <td>: {{ $buku->penerbit }}</td>
                        </tr>

                        <tr>
                            <th>Tahun Terbit</th>
                            <td>: {{ $buku->tahun_terbit }}</td>
                        </tr>

                        <tr>
                            <th>Stok Buku</th>
                            <td>
                                :

                                @if ($buku->stok > 0)

                                    <span class="badge bg-success">
                                        Tersedia ({{ $buku->stok }})
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Stok Habis
                                    </span>

                                @endif

                            </td>
                        </tr>

                    </table>

                    <hr>

                    <h5 class="fw-bold">Deskripsi Buku</h5>

                    <p class="text-muted">
                        {{ $buku->deskripsi ?? 'Belum ada deskripsi buku.' }}
                    </p>

                    {{-- Pesan berhasil --}}
                    @if (session('success'))

                        <div class="alert alert-success mt-3">
                            {{ session('success') }}
                        </div>

                    @endif

                    {{-- Pesan gagal --}}
                    @if (session('error'))

                        <div class="alert alert-danger mt-3">
                            {{ session('error') }}
                        </div>

                    @endif

                    <hr>

                    {{-- Tombol tambah ke keranjang --}}
                    @if ($buku->stok > 0)

                        <form action="{{ route('mahasiswa.keranjang.tambah', $buku->id) }}"
                              method="POST"
                              class="mt-3">

                            @csrf

                            <button type="submit"
                                    class="btn btn-primary">

                                <i class="bi bi-cart-plus"></i>
                                Tambah ke Keranjang

                            </button>

                        </form>

                    @else

                        <button type="button"
                                class="btn btn-secondary mt-3"
                                disabled>

                            <i class="bi bi-cart-x"></i>
                            Stok Buku Habis

                        </button>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
