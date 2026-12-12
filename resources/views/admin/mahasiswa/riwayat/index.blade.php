
@extends('layout.mahasiswa')

@section('title', 'Riwayat Peminjaman')

@section('subtitle', 'Riwayat transaksi peminjaman buku')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h4>Riwayat Peminjaman</h4>
        <p class="text-muted">
            Lihat seluruh riwayat transaksi peminjaman buku kamu.
        </p>
    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">
                        Total Riwayat Transaksi
                    </p>

                    <h3 class="fw-bold">
                        {{ $peminjamans->total() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar riwayat --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <h5 class="mb-3">Daftar Riwayat Peminjaman</h5>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Informasi Buku</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Pengembalian</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($peminjamans as $peminjaman)

                            @forelse ($peminjaman->detailPeminjaman as $detail)

                                <tr>

                                    {{-- Nomor --}}
                                    <td>
                                        {{ $peminjamans->firstItem() + $loop->parent->index }}
                                    </td>

                                    {{-- Informasi buku --}}
                                    <td>
                                        <strong>
                                            {{ $detail->buku->judul ?? 'Buku tidak ditemukan' }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            Penulis:
                                            {{ $detail->buku->penulis ?? '-' }}
                                        </small>
                                    </td>

                                    {{-- Tanggal pengajuan --}}
                                    <td>
                                        {{ $peminjaman->tanggal_pinjam
                                            ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    {{-- Jatuh tempo --}}
                                    <td>
                                        {{ $detail->tanggal_jatuh_tempo
                                            ? $detail->tanggal_jatuh_tempo->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    {{-- Tanggal pengembalian --}}
                                    <td>
                                        {{ $detail->tanggal_kembali
                                            ? $detail->tanggal_kembali->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    {{-- Status --}}
                                    <td>

                                        @if ($detail->status === 'Dikembalikan')
                                            <span class="badge bg-success">
                                                Dikembalikan
                                            </span>

                                        @elseif ($detail->status === 'Ditolak')
                                            <span class="badge bg-danger">
                                                Ditolak
                                            </span>

                                        @elseif ($detail->status === 'Selesai')
                                            <span class="badge bg-success">
                                                Selesai
                                            </span>

                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $detail->status }}
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center">
                                        Tidak ada detail peminjaman.
                                    </td>
                                </tr>

                            @endforelse

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">

                                    <i class="bi bi-clock-history"
                                       style="font-size: 45px;"></i>

                                    <h5 class="mt-3">
                                        Belum Ada Riwayat Peminjaman
                                    </h5>

                                    <p class="text-muted">
                                        Riwayat transaksi kamu akan muncul
                                        setelah peminjaman selesai atau ditolak.
                                    </p>

                                    <a href="{{ route('mahasiswa.katalog') }}"
                                       class="btn btn-primary">

                                        <i class="bi bi-book"></i>
                                        Jelajahi Katalog

                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $peminjamans->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>

@endsection
