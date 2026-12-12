
@extends('layout.admin')

@section('title', 'Edit Buku')

@section('subtitle', 'Perbarui informasi koleksi buku BookEase')

@section('content')

<div class="container-fluid text-start">

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <h5 class="mb-4">Form Edit Buku</h5>

            <form action="{{ route('admin.buku.update', $buku->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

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
                                {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>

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

                {{-- Input Judul --}}
                <div class="mb-3">

                    <label for="judul" class="form-label">
                        Judul Buku
                    </label>

                    <input type="text"
                           name="judul"
                           id="judul"
                           class="form-control"
                           value="{{ old('judul', $buku->judul) }}"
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
                           value="{{ old('penulis', $buku->penulis) }}"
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
                           value="{{ old('penerbit', $buku->penerbit) }}"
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
                           value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                           min="1901"
                           max="2155"
                           required>

                    @error('tahun_terbit')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Input Stok --}}
                <div class="mb-3">

                    <label for="stok" class="form-label">
                        Stok Buku
                    </label>

                    <input type="number"
                           name="stok"
                           id="stok"
                           class="form-control"
                           value="{{ old('stok', $buku->stok) }}"
                           min="0"
                           required>

                    @error('stok')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Gambar Lama --}}
                <div class="mb-3">

                    <label class="form-label">
                        Gambar Sampul Saat Ini
                    </label>

                    @if ($buku->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $buku->gambar) }}"
                                 alt="Sampul {{ $buku->judul }}"
                                 width="120">
                        </div>
                    @else
                        <p class="text-muted small">
                            Belum ada gambar sampul.
                        </p>
                    @endif

                </div>

                {{-- Upload Gambar Baru --}}
                <div class="mb-3">

                    <label for="gambar" class="form-label">
                        Ganti Gambar Sampul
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
                        Kosongkan jika tidak ingin mengganti gambar.
                        Maksimal 2 MB.
                    </small>

                </div>

                {{-- Input Deskripsi --}}
                <div class="mb-3">

                    <label for="deskripsi" class="form-label">
                        Deskripsi Buku
                    </label>

                    <textarea name="deskripsi"
                              id="deskripsi"
                              class="form-control"
                              rows="4">{{ old('deskripsi', $buku->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('admin.buku.index') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>
                        Kembali

                    </a>

                    <button type="submit" class="btn btn-primary">

                        <i class="bi bi-save"></i>
                        Perbarui Buku

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
