@extends('layout.admin')

@section('title', 'Data Peminjaman')

@section('subtitle', 'Kelola pengajuan dan transaksi peminjaman buku mahasiswa')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h4>Data Peminjaman</h4>
        <p class="text-muted">
            Kelola pengajuan, persetujuan, dan pengembalian buku mahasiswa BookEase.
        </p>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Ringkasan jumlah pengajuan --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Transaksi Peminjaman</p>
                    <h3 class="fw-bold">
                        {{ $peminjamans->total() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel peminjaman --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Daftar Transaksi Peminjaman</h5>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Mahasiswa</th>
                            <th>Informasi Buku</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status Transaksi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($peminjamans as $peminjaman)

                            <tr>

                                {{-- Nomor --}}
                                <td>
                                    {{ $peminjamans->firstItem() + $loop->index }}
                                </td>

                                {{-- Mahasiswa --}}
                                <td>
                                    <strong>
                                        {{ $peminjaman->user->name ?? 'Pengguna tidak ditemukan' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $peminjaman->user->email ?? '-' }}
                                    </small>
                                </td>

                                {{-- Informasi buku --}}
                                <td>
                                    @forelse ($peminjaman->detailPeminjaman as $detail)

                                        <div class="mb-3">

                                            <strong>
                                                {{ $detail->buku->judul ?? 'Buku tidak ditemukan' }}
                                            </strong>

                                            <br>

                                            <small class="text-muted">
                                                Penulis:
                                                {{ $detail->buku->penulis ?? '-' }}
                                            </small>

                                            <br>

                                            <small>
                                                Jatuh tempo:
                                                {{ $detail->tanggal_jatuh_tempo
                                                    ? \Carbon\Carbon::parse($detail->tanggal_jatuh_tempo)->format('d-m-Y')
                                                    : '-' }}
                                            </small>

                                            <br>

                                            <small>
                                                Tanggal kembali:
                                                {{ $detail->tanggal_kembali
                                                    ? \Carbon\Carbon::parse($detail->tanggal_kembali)->format('d-m-Y')
                                                    : 'Belum dikembalikan' }}
                                            </small>

                                            <br>

                                            @if ($detail->status === 'Menunggu')
                                                <span class="badge bg-warning text-dark">
                                                    Menunggu
                                                </span>

                                            @elseif ($detail->status === 'Disetujui')
                                                <span class="badge bg-primary">
                                                    Sedang Dipinjam
                                                </span>

                                            @elseif ($detail->status === 'Ditolak')
                                                <span class="badge bg-danger">
                                                    Ditolak
                                                </span>

                                            @elseif ($detail->status === 'Dikembalikan')
                                                <span class="badge bg-success">
                                                    Dikembalikan
                                                </span>
                                            @endif

                                        </div>

                                    @empty

                                        <span class="text-muted">
                                            Tidak ada detail buku.
                                        </span>

                                    @endforelse
                                </td>

                                {{-- Tanggal pengajuan --}}
                                <td>
                                    {{ $peminjaman->tanggal_pinjam
                                        ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                {{-- Status transaksi --}}
                                <td>

                                    @if ($peminjaman->status === 'Menunggu')

                                        <span class="badge bg-warning text-dark">
                                            Menunggu Persetujuan
                                        </span>

                                    @elseif ($peminjaman->status === 'Disetujui')

                                        <span class="badge bg-primary">
                                            Sedang Dipinjam
                                        </span>

                                    @elseif ($peminjaman->status === 'Ditolak')

                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>

                                    @elseif ($peminjaman->status === 'Selesai')

                                        <span class="badge bg-success">
                                            Selesai
                                        </span>

                                    @endif

                                </td>

                                {{-- Tombol aksi --}}
                                <td>

                                    {{-- Jika masih menunggu persetujuan --}}
                                    @if ($peminjaman->status === 'Menunggu')

                                        <div class="d-flex flex-column gap-2">

                                            <form action="{{ route('admin.peminjaman.setujui', $peminjaman->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Setujui pengajuan peminjaman ini?')">

                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-success btn-sm w-100">

                                                    <i class="bi bi-check-circle"></i>
                                                    Setujui

                                                </button>

                                            </form>

                                            <form action="{{ route('admin.peminjaman.tolak', $peminjaman->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Tolak pengajuan peminjaman ini?')">

                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm w-100">

                                                    <i class="bi bi-x-circle"></i>
                                                    Tolak

                                                </button>

                                            </form>

                                        </div>

                                    {{-- Jika buku sedang dipinjam --}}
                                    @elseif ($peminjaman->status === 'Disetujui')

                                        @foreach ($peminjaman->detailPeminjaman as $detail)

                                            @if ($detail->status === 'Disetujui')

                                                <form action="{{ route('admin.peminjaman.kembalikan', $detail->id) }}"
                                                      method="POST"
                                                      class="mb-2"
                                                      onsubmit="return confirm('Konfirmasi bahwa buku sudah diterima kembali?')">

                                                    @csrf

                                                    <button type="submit"
                                                            class="btn btn-primary btn-sm w-100">

                                                        <i class="bi bi-arrow-return-left"></i>
                                                        Terima Pengembalian

                                                    </button>

                                                </form>

                                            @elseif ($detail->status === 'Dikembalikan')

                                                <span class="text-success small">
                                                    <i class="bi bi-check-circle"></i>
                                                    Sudah dikembalikan
                                                </span>

                                            @endif

                                        @endforeach

                                    @else

                                        <span class="text-muted small">
                                            Tidak ada tindakan
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-4">

                                    <i class="bi bi-journal-x"
                                       style="font-size: 35px;"></i>

                                    <p class="mt-2 mb-0">
                                        Belum ada pengajuan peminjaman.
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