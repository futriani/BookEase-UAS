@extends('layout.admin')

@section('title', 'Data Buku')

@section('subtitle', 'Kelola koleksi buku perpustakaan BookEase')

@section('content')

<div class="container-fluid text-start">

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Bagian pencarian dan tombol tambah --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <form action="{{ route('admin.buku.index') }}"
              method="GET"
              class="d-flex gap-2">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari judul atau penulis..."
                   value="{{ request('search') }}">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>

            <a href="{{ route('admin.buku.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>

        </form>

        <a href="{{ route('admin.buku.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Buku
        </a>

    </div>

    {{-- Tabel data buku --}}
    <div class="table-responsive">

        <table class="table table-hover table-bordered align-middle">

            <thead class="table-light">
                <tr>
                    <th width="5%">No.</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Kategori</th>
                    <th>Tahun Terbit</th>
                    <th>Stok</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($bukus as $index => $buku)

                    <tr>
                        <td>
                            {{ $bukus->firstItem() + $index }}
                        </td>

                        <td>
                            <strong>{{ $buku->judul }}</strong>
                        </td>

                        <td>{{ $buku->penulis }}</td>

                        <td>{{ $buku->penerbit }}</td>

                        <td>
                            {{ $buku->kategori?->nama ?? '-' }}
                        </td>

                        <td>{{ $buku->tahun_terbit }}</td>

                        <td>
                            @if ($buku->stok > 0)
                                <span class="badge bg-success">
                                    {{ $buku->stok }}
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Habis
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                {{-- Tombol edit --}}
                                <a href="{{ route('admin.buku.edit', $buku->id) }}"
                                   class="btn btn-warning btn-sm"
                                   title="Edit Buku">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol hapus --}}
                                <form action="{{ route('admin.buku.destroy', $buku->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus buku ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Hapus Buku">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="bi bi-book fs-2 text-secondary"></i>
                            <p class="mt-2 mb-0">
                                Belum ada data buku yang tersedia.
                            </p>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    
    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

        <small class="text-muted">
            Menampilkan {{ $bukus->firstItem() ?? 0 }}
            sampai {{ $bukus->lastItem() ?? 0 }}
            dari {{ $bukus->total() }} data buku.
        </small>

        {{ $bukus->withQueryString()->links('pagination::bootstrap-5') }}

    </div>


</div>



<style>
/* Font utama halaman */
.container-fluid {
    font-family: "sans serif", Times, serif;
    font-size: 15px;
}

/* Tabel buku */
.table-buku {
    width: 100%;
    min-width: 900px;
    table-layout: fixed;
    border-collapse: collapse;
    font-family: "sans serif", Times, serif;
    font-size: 15px;
    margin-bottom: 0;
}

/* Header tabel */
.table-buku thead th {
    background-color: #edf1f5;
    font-size: 15px;
    font-weight: bold;
    text-align: center;
    vertical-align: middle;
    padding: 13px 9px;
}

/* Isi tabel */
.table-buku tbody td {
    padding: 12px 10px;
    vertical-align: middle;
    line-height: 1.4;
    overflow-wrap: break-word;
}

/* Lebar kolom */
.table-buku th:nth-child(1),
.table-buku td:nth-child(1) {
    width: 5%;
    text-align: center;
}

.table-buku th:nth-child(2),
.table-buku td:nth-child(2) {
    width: 19%;
}

.table-buku th:nth-child(3),
.table-buku td:nth-child(3) {
    width: 15%;
}

.table-buku th:nth-child(4),
.table-buku td:nth-child(4) {
    width: 13%;
}

.table-buku th:nth-child(5),
.table-buku td:nth-child(5) {
    width: 14%;
}

.table-buku th:nth-child(6),
.table-buku td:nth-child(6) {
    width: 10%;
    text-align: center;
}

.table-buku th:nth-child(7),
.table-buku td:nth-child(7) {
    width: 8%;
    text-align: center;
}

.table-buku th:nth-child(8),
.table-buku td:nth-child(8) {
    width: 16%;
    text-align: center;
}

/* Tombol aksi */
.table-buku td:last-child .btn {
    width: 34px;
    height: 34px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
}

/* Form pencarian */
.container-fluid input,
.container-fluid button,
.container-fluid a {
    font-family: "sans serif", Times, serif;
}

/* Tampilan responsif */
.table-responsive {
    overflow-x: auto;
}
</style>

@endsection