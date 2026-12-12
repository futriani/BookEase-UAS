
@extends('layout.mahasiswa')

@section('title', 'Peminjaman Saya')

@section('subtitle', 'Daftar pengajuan dan transaksi peminjaman buku')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h4>Peminjaman Saya</h4>
        <p class="text-muted">
            Pantau status pengajuan dan transaksi peminjaman buku kamu.
        </p>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Informasi jumlah transaksi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="text-muted mb-2">
                Total Pengajuan Peminjaman
            </h6>

            <h3 class="fw-bold mb-0">
                {{ $peminjamans->total() }}
            </h3>
        </div>
    </div>

    {{-- Daftar peminjaman --}}
    @forelse ($peminjamans as $peminjaman)

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white d-flex
                        justify-content-between align-items-center">

                <div>
                    <strong>
                        Peminjaman #{{ $peminjaman->id }}
                    </strong>

                    <div class="text-muted small">
                        Tanggal Pengajuan:

                        {{ $peminjaman->tanggal_pinjam
                            ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                {{-- Status transaksi --}}
                @if ($peminjaman->status === 'Menunggu')

                    <span class="badge bg-warning text-dark">
                        Menunggu Persetujuan
                    </span>

                @elseif ($peminjaman->status === 'Disetujui')

                    <span class="badge bg-success">
                        Disetujui
                    </span>

                @elseif ($peminjaman->status === 'Ditolak')

                    <span class="badge bg-danger">
                        Ditolak
                    </span>

                @elseif ($peminjaman->status === 'Selesai')

                    <span class="badge bg-info text-dark">
                        Selesai
                    </span>

                @else

                    <span class="badge bg-secondary">
                        {{ $peminjaman->status }}
                    </span>

                @endif

            </div>

            <div class="card-body">

                @foreach ($peminjaman->detailPeminjaman as $detail)

                    <div class="row align-items-center">

                        {{-- Informasi buku --}}
                        <div class="col-md-7">

                            <h5 class="fw-bold mb-2">
                                {{ $detail->buku->judul ?? 'Buku tidak ditemukan' }}
                            </h5>

                            <p class="text-muted mb-1">
                                Penulis:
                                {{ $detail->buku->penulis ?? '-' }}
                            </p>

                            <p class="text-muted mb-1">
                                Penerbit:
                                {{ $detail->buku->penerbit ?? '-' }}
                            </p>

                            <p class="text-muted mb-0">
                                Jumlah: 1 buku
                            </p>

                        </div>

                        {{-- Informasi tanggal dan status --}}
                        <div class="col-md-5 mt-3 mt-md-0">

                            <p class="mb-2">
                                <strong>Jatuh Tempo:</strong>

                                {{ $detail->tanggal_jatuh_tempo
                                    ? $detail->tanggal_jatuh_tempo->format('d-m-Y')
                                    : 'Belum ditentukan' }}
                            </p>

                            <p class="mb-2">
                                <strong>Tanggal Kembali:</strong>

                                {{ $detail->tanggal_kembali
                                    ? $detail->tanggal_kembali->format('d-m-Y')
                                    : 'Belum dikembalikan' }}
                            </p>

                            <p class="mb-2">
                                <strong>Status Buku:</strong>

                                @if ($detail->status === 'Menunggu')

                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>

                                @elseif ($detail->status === 'Disetujui')

                                    <span class="badge bg-success">
                                        Disetujui
                                    </span>

                                @elseif ($detail->status === 'Ditolak')

                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>

                                @elseif ($detail->status === 'Dikembalikan')

                                    <span class="badge bg-info text-dark">
                                        Dikembalikan
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        {{ $detail->status }}
                                    </span>

                                @endif

                            </p>

                            {{-- Status perpanjangan --}}
                            @if ($detail->status_perpanjangan)

                                <p class="mb-2">
                                    <strong>Status Perpanjangan:</strong>

                                    @if ($detail->status_perpanjangan === 'Menunggu')

                                        <span class="badge bg-warning text-dark">
                                            Menunggu Persetujuan
                                        </span>

                                    @elseif ($detail->status_perpanjangan === 'Disetujui')

                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>

                                    @elseif ($detail->status_perpanjangan === 'Ditolak')

                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>

                                    @endif
                                </p>

                            @endif

                            {{-- Tombol pengajuan perpanjangan --}}
                            @if (
                                $detail->status === 'Disetujui' &&
                                $detail->tanggal_kembali === null &&
                                $detail->tanggal_jatuh_tempo &&
                                $detail->tanggal_jatuh_tempo->gt(today()) &&
                                $detail->jumlah_perpanjangan < 1 &&
                                $detail->status_perpanjangan !== 'Menunggu'
                            )

                                <div class="mt-3">

                                    @if ($detail->status_perpanjangan === 'Ditolak')

                                        <p class="text-danger small mb-2">
                                            Pengajuan sebelumnya ditolak.
                                            Kamu masih dapat mengajukan kembali.
                                        </p>

                                    @endif

                                    <form action="{{ route(
                                        'mahasiswa.peminjaman.perpanjang',
                                        $detail->id
                                    ) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin mengajukan perpanjangan peminjaman buku ini?')">

                                        @csrf

                                        <button type="submit"
                                                class="btn btn-primary btn-sm">

                                            <i class="bi bi-calendar-plus me-1"></i>

                                            Ajukan Perpanjangan

                                        </button>

                                    </form>

                                    <small class="text-muted d-block mt-2">
                                        Tambahan waktu 7 hari setelah disetujui admin.
                                    </small>

                                </div>

                            @elseif ($detail->status_perpanjangan === 'Menunggu')

                                <div class="alert alert-warning py-2 mt-3 mb-0">
                                    <i class="bi bi-clock me-1"></i>

                                    Pengajuan perpanjangan sedang menunggu
                                    persetujuan admin.
                                </div>

                            @elseif (
                                $detail->jumlah_perpanjangan >= 1 &&
                                $detail->status === 'Disetujui'
                            )

                                <div class="alert alert-success py-2 mt-3 mb-0">
                                    <i class="bi bi-check-circle me-1"></i>

                                    Buku sudah berhasil diperpanjang.
                                </div>

                            @elseif (
                                $detail->status === 'Disetujui' &&
                                $detail->tanggal_jatuh_tempo &&
                                !$detail->tanggal_jatuh_tempo->gt(today()) &&
                                $detail->tanggal_kembali === null
                            )

                                <div class="alert alert-secondary py-2 mt-3 mb-0">
                                    Masa pengajuan perpanjangan telah berakhir.
                                </div>

                            @endif

                        </div>

                    </div>

                    @if (!$loop->last)
                        <hr class="my-4">
                    @endif

                @endforeach

            </div>

        </div>

    @empty

        {{-- Jika belum ada peminjaman --}}
        <div class="card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <i class="bi bi-journal-x text-secondary"
                   style="font-size: 55px;"></i>

                <h5 class="mt-3">
                    Belum Ada Peminjaman
                </h5>

                <p class="text-muted">
                    Kamu belum memiliki pengajuan peminjaman buku.
                </p>

                <a href="{{ route('mahasiswa.katalog') }}"
                   class="btn btn-primary">

                    <i class="bi bi-book"></i>
                    Jelajahi Katalog Buku

                </a>

            </div>

        </div>

    @endforelse

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $peminjamans->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
