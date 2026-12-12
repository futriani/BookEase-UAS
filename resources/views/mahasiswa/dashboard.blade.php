
@extends('layout.mahasiswa')

@section('title', 'Dashboard Mahasiswa')

@section('subtitle', 'Selamat datang di BookEase')

@section('content')

<div class="container-fluid">

    {{-- Pesan selamat datang --}}
    <div class="alert alert-primary">

        <h4>Selamat Datang di BookEase!</h4>

        <p class="mb-2">
            Halo, {{ Auth::user()->name }}.
        </p>

        <p class="mb-0">
            Kamu berhasil masuk sebagai mahasiswa.
        </p>

    </div>

    {{-- Informasi akun mahasiswa --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <h5 class="card-title mb-3">
                Informasi Akun
            </h5>

            <p>
                <strong>Nama:</strong>
                {{ Auth::user()->name }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ Auth::user()->email }}
            </p>

            <p class="mb-0">
                <strong>Role:</strong>
                <span class="badge bg-success">
                    Mahasiswa
                </span>
            </p>

        </div>

    </div>

</div>

@endsection
