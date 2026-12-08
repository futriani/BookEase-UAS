
@extends('layout.admin')

@section('title', 'Data Mahasiswa')

@section('subtitle', 'Kelola data mahasiswa yang terdaftar di BookEase')

@section('content')

<div class="container-fluid text-start">

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Bagian pencarian --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <form action="{{ route('admin.mahasiswa.index') }}"
              method="GET"
              class="d-flex gap-2">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama atau email mahasiswa..."
                   value="{{ request('search') }}">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>

            <a href="{{ route('admin.mahasiswa.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>

        </form>

    </div>

    {{-- Tabel data mahasiswa --}}
    <div class="table-responsive">

        <table class="table table-hover table-bordered align-middle">

            <thead class="table-light">
                <tr>
                    <th width="8%">No.</th>
                    <th>Nama Mahasiswa</th>
                    <th>Email</th>
                    <th>Tanggal Terdaftar</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($mahasiswas as $index => $mahasiswa)

                    <tr>
                        <td>
                            {{ $mahasiswas->firstItem() + $index }}
                        </td>

                        <td>
                            <strong>{{ $mahasiswa->name }}</strong>
                        </td>

                        <td>
                            {{ $mahasiswa->email }}
                        </td>

                        <td>
                            {{ $mahasiswa->created_at
                                ? $mahasiswa->created_at->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center py-4">

                            <i class="bi bi-people fs-2 text-secondary"></i>

                            <p class="mt-2 mb-0">
                                Belum ada data mahasiswa yang tersedia.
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
            Menampilkan {{ $mahasiswas->firstItem() ?? 0 }}
            sampai {{ $mahasiswas->lastItem() ?? 0 }}
            dari {{ $mahasiswas->total() }} data mahasiswa.
        </small>

        {{ $mahasiswas->withQueryString()->links() }}

    </div>

</div>

@endsection
