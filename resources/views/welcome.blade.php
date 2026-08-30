<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Desktop Saya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h1 class="card-title text-primary">Selamat Datang!</h1>
                <p class="card-text text-muted">Aplikasi Desktop berbasis Laravel + Bootstrap + SQLite.</p>
                <button class="btn btn-primary" onclick="alert('Tombol berfungsi!')">
                    Coba Tombol Bootstrap
                </button>
            </div>
        </div>
    </div>
</body>
</html>