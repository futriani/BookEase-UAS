
@extends('layout.admin')

@section('title', 'Pengembalian Buku')

@section('subtitle', 'Kelola pengembalian buku mahasiswa')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h4>Pengembalian Buku</h4>
        <p class="text-muted">
            Kelola buku yang sedang dipinjam dan konfirmasi pengembaliannya.
        </p>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">
                        Total Transaksi Aktif
                    </p>
                    <h3 class="fw-bold">
                        {{ $peminjamans->total() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar buku yang sedang dipinjam --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <h5 class="mb-3">
                Daftar Buku yang Sedang Dipinjam
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Mahasiswa</th>
                            <th>Informasi Buku</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Jatuh Tempo</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($peminjamans as $peminjaman)

                            @foreach ($peminjaman->detailPeminjaman as $detail)

                                <tr>

                                    {{-- Nomor --}}
                                    <td>
                                        {{ $peminjamans->firstItem() + $loop->parent->index }}
                                    </td>

                                    {{-- Mahasiswa --}}
                                    <td>
                                        <strong>
                                            {{ $peminjaman->user->name ?? 'Tidak diketahui' }}
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $peminjaman->user->email ?? '-' }}
                                        </small>
                                    </td>

                                    {{-- Buku --}}
                                    <td>
                                        <strong>
                                            {{ $detail->buku->judul ?? 'Buku tidak ditemukan' }}
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            Penulis:
                                            {{ $detail->buku->penulis ?? '-' }}
                                        </small>
                                        <br>
                                        <span class="badge bg-primary">
                                            Sedang Dipinjam
                                        </span>
                                    </td>

                                    {{-- Tanggal pengajuan --}}
                                    <td>
                                        {{ $peminjaman->tanggal_pinjam
                                            ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    {{-- Tanggal jatuh tempo --}}
                                    <td>
                                        @if ($detail->tanggal_jatuh_tempo)
                                            {{ $detail->tanggal_jatuh_tempo->format('d-m-Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- Aksi --}}
                                    <td>

                                        <form action="{{ route('admin.peminjaman.kembalikan', $detail->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah buku sudah diterima kembali dari mahasiswa?')">

                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-primary btn-sm">

                                                <i class="bi bi-arrow-return-left"></i>
                                                Terima Pengembalian

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endforeach

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center py-5">

                                    <i class="bi bi-journal-check"
                                       style="font-size: 45px;"></i>

                                    <h5 class="mt-3">
                                        Tidak Ada Buku yang Sedang Dipinjam
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Belum ada transaksi peminjaman yang perlu dikembalikan.
                                    </p>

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
