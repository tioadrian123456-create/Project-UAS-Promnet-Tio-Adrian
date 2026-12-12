<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Ditolak</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5 text-center">
        <h1 class="display-1 fw-bold text-danger">403</h1>
        <h3 class="mb-3">Akses Ditolak</h3>
        <p class="mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin.' }}</p>
        <a href="{{ route('user.beranda') }}" class="btn btn-success">Kembali ke Beranda</a>
    </div>
</body>
</html>
