
@extends('layout.admin')

@section('title', 'Data Kategori')

@section('subtitle', 'Kelola kategori buku perpustakaan BookEase')

@section('content')

<div class="container-fluid text-start">

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pesan error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pencarian dan tombol tambah --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <form action="{{ route('admin.kategori.index') }}"
              method="GET"
              class="d-flex gap-2">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama kategori..."
                   value="{{ request('search') }}">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>

            <a href="{{ route('admin.kategori.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>

        </form>

        <a href="{{ route('admin.kategori.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>

    </div>

    {{-- Tabel data kategori --}}
    <div class="table-responsive">

        <table class="table table-hover table-bordered align-middle">

            <thead class="table-light">
                <tr>
                    <th width="8%">No.</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Buku</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($kategoris as $index => $kategori)

                    <tr>
                        <td>
                            {{ $kategoris->firstItem() + $index }}
                        </td>

                        <td>
                            <strong>{{ $kategori->nama }}</strong>
                        </td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $kategori->buku_count }} Buku
                            </span>
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                {{-- Tombol edit --}}
                                <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                                   class="btn btn-warning btn-sm"
                                   title="Edit Kategori">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol hapus --}}
                                <form action="{{ route('admin.kategori.destroy', $kategori->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Hapus Kategori">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <i class="bi bi-tags fs-2 text-secondary"></i>

                            <p class="mt-2 mb-0">
                                Belum ada data kategori yang tersedia.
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
            Menampilkan {{ $kategoris->firstItem() ?? 0 }}
            sampai {{ $kategoris->lastItem() ?? 0 }}
            dari {{ $kategoris->total() }} data kategori.
        </small>

        {{ $kategoris->withQueryString()->links() }}

    </div>

</div>

@endsection
