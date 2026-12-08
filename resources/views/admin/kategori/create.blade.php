
@extends('layout.admin')

@section('title', 'Tambah Kategori')

@section('subtitle', 'Tambahkan kategori baru untuk koleksi buku BookEase')

@section('content')

<div class="container-fluid text-start">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-tags me-2"></i>
                Form Tambah Kategori
            </h5>
        </div>

        <div class="card-body p-4">

            {{-- Form tambah kategori --}}
            <form action="{{ route('admin.kategori.store') }}"
                  method="POST">

                @csrf

                {{-- Input nama kategori --}}
                <div class="mb-4">

                    <label for="nama" class="form-label fw-semibold">
                        Nama Kategori
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           id="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           placeholder="Contoh: Novel, Sejarah, Biografi"
                           value="{{ old('nama') }}"
                           maxlength="100"
                           required>

                    {{-- Pesan validasi --}}
                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Masukkan nama kategori buku maksimal 100 karakter.
                    </small>

                </div>

                {{-- Tombol aksi --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.kategori.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Kategori
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection