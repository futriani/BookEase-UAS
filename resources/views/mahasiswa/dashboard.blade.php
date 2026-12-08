
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - BookEase</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="alert alert-primary">

            <h4>Selamat Datang di BookEase!</h4>

            <p class="mb-2">
                Halo, {{ Auth::user()->name }}.
            </p>

            <p class="mb-0">
                Kamu berhasil masuk sebagai mahasiswa.
            </p>

        </div>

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
                    <span class="badge bg-success">Mahasiswa</span>
                </p>

            </div>

             {{-- Tombol Logout --}}
        <div class="mt-4">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger">
                    Logout
                </button>

            </form>

        </div>
        </div>

    </div>

</body>
</html>
