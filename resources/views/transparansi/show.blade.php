<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $kampanye->judul }} - Transparansi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <a href="{{ route('transparansi.index') }}">&larr; Semua kampanye</a>
    <h3 class="text-success mt-2">{{ $kampanye->judul }}</h3>
    <p class="text-muted">{{ $kampanye->deskripsi }}</p>

    <div class="row g-3 mb-2">
        <div class="col-md-4"><div class="card p-3 border-success">
            <small class="text-muted">Dana Terkumpul</small>
            <h4 class="mb-0" id="terkumpul">...</h4></div></div>
        <div class="col-md-4"><div class="card p-3 border-primary">
            <small class="text-muted">Dana Tersalurkan</small>
            <h4 class="mb-0" id="tersalurkan">...</h4></div></div>
        <div class="col-md-4"><div class="card p-3 border-warning">
            <small class="text-muted">Sisa Dana</small>
            <h4 class="mb-0" id="sisa">...</h4></div></div>
    </div>
    <small class="text-muted">Diperbarui otomatis tiap 5 detik. Terakhir: <span id="waktu">-</span></small>

    <h5 class="mt-4">Laporan Penyaluran</h5>
    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr><th>Tanggal</th><th>Penerima Manfaat</th><th class="text-end">Nominal</th><th>Keterangan</th><th>Bukti</th></tr>
        </thead>
        <tbody id="daftar-penyaluran">
            <tr><td colspan="5" class="text-center text-muted">Memuat...</td></tr>
        </tbody>
    </table>
</div>

<script>
    const KAMPANYE_ID = {{ $kampanye->id }};
    const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

    async function perbaruiDasbor(id) {
        try {
            const r = await fetch(`/api/kampanye/${id}/ringkasan`, { headers: { 'Accept': 'application/json' } });
            const d = await r.json();
            document.getElementById('terkumpul').textContent   = rupiah(d.dana_terkumpul);
            document.getElementById('tersalurkan').textContent = rupiah(d.dana_tersalurkan);
            document.getElementById('sisa').textContent        = rupiah(d.sisa_dana);
            document.getElementById('waktu').textContent       = new Date(d.diperbarui).toLocaleTimeString('id-ID');
        } catch (e) {
            console.error('Gagal memuat ringkasan', e);
        }
    }

    async function perbaruiPenyaluran(id) {
        try {
            const r = await fetch(`/api/kampanye/${id}/penyaluran`, { headers: { 'Accept': 'application/json' } });
            const list = await r.json();
            const tbody = document.getElementById('daftar-penyaluran');

            if (!list.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Belum ada penyaluran.</td></tr>';
                return;
            }

            tbody.innerHTML = list.map(p => `
                <tr>
                    <td>${p.tanggal}</td>
                    <td>${p.penerima_manfaat}</td>
                    <td class="text-end">${rupiah(p.nominal)}</td>
                    <td>${p.keterangan ?? ''}</td>
                    <td><a href="${p.bukti}" target="_blank">Lihat</a></td>
                </tr>`).join('');
        } catch (e) {
            console.error('Gagal memuat penyaluran', e);
        }
    }

    function muatSemua() {
        perbaruiDasbor(KAMPANYE_ID);
        perbaruiPenyaluran(KAMPANYE_ID);
    }

    muatSemua();                    // langsung tampil saat halaman dibuka
    setInterval(muatSemua, 5000);   // lalu perbarui tiap 5 detik
</script>
</body>
</html>