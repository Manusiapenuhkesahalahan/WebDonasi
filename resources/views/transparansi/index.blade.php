<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transparansi Dana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3 class="text-success mb-3">Transparansi Dana Donasi</h3>
    <div class="list-group">
        @forelse($kampanye as $k)
            <a class="list-group-item list-group-item-action" href="{{ route('transparansi.show', $k) }}">
                <strong>{{ $k->judul }}</strong>
                <span class="text-muted d-block">Klik untuk melihat laporan real-time</span>
            </a>
        @empty
            <div class="text-muted">Belum ada kampanye aktif.</div>
        @endforelse
    </div>
</div>
</body>
</html>