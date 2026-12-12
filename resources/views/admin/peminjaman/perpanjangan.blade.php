
@extends('layout.admin')

@section('title', 'Pengajuan Perpanjangan')

@section('subtitle', 'Kelola permohonan perpanjangan peminjaman mahasiswa')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4>Pengajuan Perpanjangan</h4>
        <p class="text-muted">
            Daftar mahasiswa yang mengajukan tambahan masa peminjaman buku.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <p class="text-muted mb-1">
                Pengajuan Menunggu Persetujuan
            </p>
            <h3 class="fw-bold mb-0">
                {{ $details->total() }}
            </h3>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Daftar Pengajuan Perpanjangan</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Mahasiswa</th>
                            <th>Informasi Buku</th>
                            <th>Jatuh Tempo Lama</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($details as $detail)
                            <tr>
                                <td>
                                    {{ $details->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $detail->peminjaman->user->name ?? '-' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $detail->peminjaman->user->email ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    <strong>
                                        {{ $detail->buku->judul ?? '-' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        Penulis: {{ $detail->buku->penulis ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $detail->tanggal_jatuh_tempo
                                        ? $detail->tanggal_jatuh_tempo->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $detail->tanggal_pengajuan_perpanjangan
                                        ? $detail->tanggal_pengajuan_perpanjangan->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    <div class="d-flex flex-column gap-2">

                                        <form action="{{ route('admin.perpanjangan.setujui', $detail->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Setujui perpanjangan selama 7 hari?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm w-100">
                                                <i class="bi bi-check-circle"></i>
                                                Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.perpanjangan.tolak', $detail->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Tolak pengajuan perpanjangan ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                                <i class="bi bi-x-circle"></i>
                                                Tolak
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="bi bi-calendar-check"
                                       style="font-size: 35px;"></i>
                                    <p class="mt-2 mb-0">
                                        Belum ada pengajuan perpanjangan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $details->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

@endsection