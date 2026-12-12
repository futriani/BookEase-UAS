
@extends('layout.admin')

@section('title', 'Tambah Buku')

@section('subtitle', 'Tambahkan koleksi buku baru ke perpustakaan BookEase')

@section('content')

<div class="container-fluid text-start">

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <h5 class="mb-4">Form Tambah Buku</h5>

            {{-- Form Tambah Buku --}}
            <form action="{{ route('admin.buku.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- Input Kategori --}}
                <div class="mb-3">

                    <label for="kategori_id" class="form-label">
                        Kategori Buku
                    </label>

                    <select name="kategori_id"
                            id="kategori_id"
                            class="form-select"
                            required>

                        <option value="">-- Pilih Kategori --</option>

                        @foreach ($kategoris as $kategori)

                            <option value="{{ $kategori->id }}"
                                {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>

                                {{ $kategori->nama }}

                            </option>

                        @endforeach

                    </select>

                    @error('kategori_id')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Input Judul Buku --}}
                <div class="mb-3">

                    <label for="judul" class="form-label">
                        Judul Buku
                    </label>

                    <input type="text"
                           name="judul"
                           id="judul"
                           class="form-control"
                           value="{{ old('judul') }}"
                           placeholder="Masukkan judul buku"
                           maxlength="150"
                           required>

                    @error('judul')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Input Penulis --}}
                <div class="mb-3">

                    <label for="penulis" class="form-label">
                        Penulis Buku
                    </label>

                    <input type="text"
                           name="penulis"
                           id="penulis"
                           class="form-control"
                           value="{{ old('penulis') }}"
                           placeholder="Masukkan nama penulis buku"
                           maxlength="100"
                           required>

                    @error('penulis')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Input Penerbit --}}
                <div class="mb-3">

                    <label for="penerbit" class="form-label">
                        Penerbit Buku
                    </label>

                    <input type="text"
                           name="penerbit"
                           id="penerbit"
                           class="form-control"
                           value="{{ old('penerbit') }}"
                           placeholder="Masukkan nama penerbit buku"
                           maxlength="100"
                           required>

                    @error('penerbit')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Input Tahun Terbit --}}
                <div class="mb-3">

                    <label for="tahun_terbit" class="form-label">
                        Tahun Terbit
                    </label>

                    <input type="number"
                           name="tahun_terbit"
                           id="tahun_terbit"
                           class="form-control"
                           value="{{ old('tahun_terbit') }}"
                           placeholder="Masukkan tahun terbit"
                           min="1901"
                           max="2155"
                           step="1"
                           required>

                    @error('tahun_terbit')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Input Stok Buku --}}
                <div class="mb-3">

                    <label for="stok" class="form-label">
                        Stok Buku
                    </label>

                    <input type="number"
                           name="stok"
                           id="stok"
                           class="form-control"
                           value="{{ old('stok', 0) }}"
                           placeholder="Masukkan jumlah stok buku"
                           min="0"
                           step="1"
                           required>

                    @error('stok')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Input Gambar Sampul Buku --}}
                <div class="mb-3">

                    <label for="gambar" class="form-label">
                        Gambar Sampul Buku
                    </label>

                    <input type="file"
                           name="gambar"
                           id="gambar"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    @error('gambar')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Format gambar: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                </div>

                {{-- Input Deskripsi Buku --}}
                <div class="mb-3">

                    <label for="deskripsi" class="form-label">
                        Deskripsi Buku
                    </label>

                    <textarea name="deskripsi"
                              id="deskripsi"
                              class="form-control"
                              rows="4"
                              placeholder="Masukkan deskripsi atau gambaran isi buku">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Tombol Simpan dan Kembali --}}
                <div class="d-flex justify-content-end gap-2 mt-4">

                    {{-- Tombol Kembali --}}
                    <a href="{{ route('admin.buku.index') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>
                        Kembali

                    </a>

                    {{-- Tombol Simpan --}}
                    <button type="submit" class="btn btn-primary">

                        <i class="bi bi-save"></i>
                        Simpan Buku

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection