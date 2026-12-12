
@extends('layout.mahasiswa')

@section('title', 'Riwayat Peminjaman')

@section('subtitle', 'Daftar riwayat transaksi peminjaman buku')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold">Riwayat Peminjaman</h4>
        <p class="text-muted">
            Lihat riwayat peminjaman buku yang telah selesai atau ditolak.
        </p>
    </div>

    {{-- Ringkasan riwayat --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">
                        Total Riwayat Peminjaman
                    </p>

                    <h3 class="fw-bold">
                        {{ $peminjamans->total() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar riwayat --}}
    @forelse ($peminjamans as $peminjaman)

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                {{-- Informasi transaksi --}}
                <div class="d-flex justify-content-between
                            align-items-start flex-wrap mb-3">

                    <div>
                        <h6 class="fw-bold mb-1">
                            Peminjaman #{{ $peminjaman->id }}
                        </h6>

                        <small class="text-muted">
                            Tanggal Pengajuan:
                            {{ $peminjaman->tanggal_pinjam
                                ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y')
                                : '-' }}
                        </small>
                    </div>

                    {{-- Status transaksi --}}
                    <div>
                        @if ($peminjaman->status === 'Selesai')

                            <span class="badge bg-success">
                                Selesai
                            </span>

                        @elseif ($peminjaman->status === 'Ditolak')

                            <span class="badge bg-danger">
                                Ditolak
                            </span>

                        @else

                            <span class="badge bg-secondary">
                                {{ $peminjaman->status }}
                            </span>

                        @endif
                    </div>

                </div>

                <hr>

                {{-- Detail buku --}}
                @foreach ($peminjaman->detailPeminjaman as $detail)

                    <div class="row g-3">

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

                            <p class="text-muted mb-1">
                                Status Buku:

                                @if ($detail->status === 'Dikembalikan')

                                    <span class="badge bg-success">
                                        Dikembalikan
                                    </span>

                                @elseif ($detail->status === 'Ditolak')

                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        {{ $detail->status }}
                                    </span>

                                @endif
                            </p>

                        </div>

                        <div class="col-md-5">

                            <p class="mb-2">
                                <strong>Jatuh Tempo:</strong>

                                {{ $detail->tanggal_jatuh_tempo
                                    ? \Carbon\Carbon::parse($detail->tanggal_jatuh_tempo)->format('d-m-Y')
                                    : 'Tidak ditentukan' }}
                            </p>

                            <p class="mb-2">
                                <strong>Tanggal Kembali:</strong>

                                {{ $detail->tanggal_kembali
                                    ? \Carbon\Carbon::parse($detail->tanggal_kembali)->format('d-m-Y')
                                    : 'Belum dikembalikan' }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    @empty

        {{-- Jika belum ada riwayat --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">

                <i class="bi bi-clock-history text-secondary"
                   style="font-size: 55px;"></i>

                <h5 class="fw-bold mt-3">
                    Belum Ada Riwayat Peminjaman
                </h5>

                <p class="text-muted">
                    Riwayat peminjaman buku yang sudah selesai
                    atau ditolak akan ditampilkan di halaman ini.
                </p>

                <a href="{{ route('mahasiswa.katalog') }}"
                   class="btn btn-primary mt-2">

                    <i class="bi bi-book"></i>
                    Lihat Katalog Buku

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
