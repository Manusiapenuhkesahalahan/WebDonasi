@props(['s'])
@php
    $peta = [
        'menunggu'      => ['badge-warning', 'bg-warning', 'Menunggu'],
        'terverifikasi' => ['badge-success', 'bg-success', 'Berhasil'],
        'ditolak'       => ['badge-error',   'bg-light-error', 'Gagal'],
        'aktif'         => ['badge-success', 'bg-success', 'Aktif'],
        'selesai'       => ['badge-muted',   'bg-light-outline', 'Selesai'],
    ][$s] ?? ['badge-muted', 'bg-light-outline', ucfirst($s)];
@endphp
<span role="status" class="badge {{ $peta[0] }}"><span class="w-1.5 h-1.5 rounded-full {{ $peta[1] }}"></span>{{ $peta[2] }}</span>
