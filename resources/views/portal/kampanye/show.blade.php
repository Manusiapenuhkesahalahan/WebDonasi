@extends('layouts.portal')
@section('title', $kampanye->judul)

@php
    $terkumpul        = $kampanye->danaTerkumpul();
    $tersalurkan      = $kampanye->danaTersalurkan();
    $pct              = $kampanye->persentase($terkumpul);
    $aktif            = $kampanye->status === 'aktif';
    $urlDonasi        = route('donatur.donasi.create', ['kampanye' => $kampanye->id]);
    $daftarPenyaluran = $penyaluran ?? $kampanye->penyaluran()->latest('tanggal')->get();
@endphp

@section('content')
<nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-body text-body-sm text-light-on-surface-variant">
    <a href="{{ route('portal.kampanye.index') }}" class="inline-flex items-center gap-1 hover:text-light-primary">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span> Semua kampanye
    </a>
</nav>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
    {{-- Kiri: gambar + informasi --}}
    <div class="lg:col-span-7 flex flex-col gap-5">
        <div class="relative aspect-video overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-high">
            @if($kampanye->gambar_url)
                <img src="{{ $kampanye->gambar_url }}" alt="{{ $kampanye->judul }}" class="w-full h-full object-cover" decoding="async">
            @else
                <div class="w-full h-full flex items-center justify-center text-light-outline"><span class="material-symbols-outlined text-[72px]">volunteer_activism</span></div>
            @endif
            <span class="absolute top-3 left-3"><x-status :s="$kampanye->status" /></span>
        </div>

        <header class="flex flex-col gap-2">
            <h1 class="font-headline text-headline-md text-balance">{{ $kampanye->judul }}</h1>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 font-body text-body-sm text-light-on-surface-variant">
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">event</span>{{ $kampanye->tanggal_mulai->translatedFormat('d M Y') }} – {{ $kampanye->tanggal_selesai->translatedFormat('d M Y') }}</span>
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">groups</span>{{ $jumlahDonatur }} donatur</span>
            </div>
        </header>

        {{-- Tab --}}
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar" role="tablist">
            <button type="button" data-tab="tentang"    class="chip chip-on">Tentang</button>
            <button type="button" data-tab="penyaluran" class="chip">Laporan Penyaluran</button>
            <button type="button" data-tab="donatur"    class="chip">Donatur</button>
        </div>

        <div id="pane-tentang" class="card p-5">
            <p class="font-body text-body-md text-light-on-surface whitespace-pre-line">{{ $kampanye->deskripsi }}</p>
        </div>

        <div id="pane-penyaluran" class="card p-5 hidden">
            <div class="flex items-start gap-2.5 px-3.5 py-3 rounded bg-light-surface-container-low mb-4">
                <span class="material-symbols-outlined text-[20px] text-light-primary">verified_user</span>
                <p class="font-body text-body-sm text-light-on-surface-variant">Setiap penyaluran dana dicatat oleh admin beserta foto buktinya. Klik foto bukti untuk memperbesar.</p>
            </div>
            <ul id="daftar-penyaluran" class="divide-y divide-light-outline-variant">
                @forelse($daftarPenyaluran as $p)
                    @php
                        $urlBukti = $p->bukti_penyaluran
                            ? (\Illuminate\Support\Str::startsWith($p->bukti_penyaluran, ['http://', 'https://', 'data:image/'])
                                ? $p->bukti_penyaluran
                                : asset('storage/' . ltrim($p->bukti_penyaluran, '/')))
                            : '';
                    @endphp
                    <li class="flex flex-col sm:flex-row gap-3.5 py-4 first:pt-0 last:pb-0">
                        @if($urlBukti)
                            <button type="button"
                                    data-buka-bukti="{{ $urlBukti }}"
                                    data-judul-bukti="Penyaluran Rp {{ number_format($p->nominal, 0, ',', '.') }} - {{ $p->penerima_manfaat }}"
                                    class="group relative w-full sm:w-28 aspect-video sm:aspect-square shrink-0 overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-high cursor-pointer text-left">
                                <img src="{{ $urlBukti }}"
                                     alt="Bukti penyaluran"
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-200 group-hover:scale-105"
                                     onerror="this.outerHTML='<div class=\'w-full h-full flex flex-col items-center justify-center text-light-outline p-2 text-center\'><span class=\'material-symbols-outlined text-[24px]\'>image_not_supported</span><span class=\'text-[11px]\'>Foto belum tersedia</span></div>'">
                                <span class="absolute bottom-1.5 right-1.5 rounded bg-black/65 px-1.5 py-0.5 text-[11px] text-white inline-flex items-center gap-0.5">
                                    <span class="material-symbols-outlined text-[13px]">zoom_in</span> Lihat
                                </span>
                            </button>
                        @endif
                        <div class="flex flex-col gap-1 min-w-0 flex-1">
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d M Y') }}</span>
                            <span class="font-mono text-mono-md text-light-primary tabular-nums">@rupiah($p->nominal)</span>
                            <span class="font-body text-body-md text-light-on-surface">Diterima oleh <strong>{{ $p->penerima_manfaat }}</strong></span>
                            @if($p->keterangan)
                                <span class="font-body text-body-sm text-light-on-surface-variant whitespace-pre-line">{{ $p->keterangan }}</span>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="font-body text-body-md text-light-on-surface-variant">Belum ada penyaluran dana. Dana akan disalurkan setelah donasi terverifikasi.</li>
                @endforelse
            </ul>
        </div>

        <div id="pane-donatur" class="card p-5 hidden">
            <ul class="divide-y divide-light-outline-variant">
                @forelse($donasiTerbaru as $d)
                    <li class="py-3 first:pt-0 last:pb-0 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-full bg-light-surface-container-high text-light-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">person</span>
                        </span>
                        <div class="flex-1 min-w-0">
                            <p class="font-title text-title-sm truncate">{{ $d->nama_samaran }}</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $d->tanggal_donasi->translatedFormat('d M Y') }}</p>
                        </div>
                        <span class="font-mono text-mono-sm text-light-primary tabular-nums">@rupiah($d->nominal)</span>
                    </li>
                @empty
                    <li class="font-body text-body-md text-light-on-surface-variant">Belum ada donasi terverifikasi. Jadilah yang pertama!</li>
                @endforelse
            </ul>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-3">Nama donatur disamarkan untuk menjaga privasi.</p>
        </div>
    </div>

    {{-- Kanan: ringkasan real-time --}}
    <aside class="lg:col-span-5 card p-5 sm:p-6 flex flex-col gap-4 lg:sticky lg:top-24">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-light-on-surface-variant">Dana terkumpul</span>
            <span class="inline-flex items-center gap-1.5 font-label text-label-md text-light-error">
                <span class="w-2 h-2 rounded-full bg-light-error animate-pulse"></span> LIVE
            </span>
        </div>
        <div class="flex flex-col gap-1">
            <span id="r-terkumpul" class="font-headline text-headline-md text-light-primary tabular-nums">@rupiah($terkumpul)</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">dari target <strong class="tabular-nums">@rupiah($kampanye->target_dana)</strong></span>
        </div>
        <div class="flex flex-col gap-1.5">
            <div class="bar"><div id="r-bar" style="width: {{ $pct }}%"></div></div>
            <span class="font-body text-body-sm text-light-on-surface-variant"><span id="r-pct">{{ $pct }}</span>% dari target tercapai</span>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <div class="rounded bg-light-surface-container-low p-3"><p class="font-label text-label-md text-light-on-surface-variant">Tersalurkan</p><p id="r-tersalurkan" class="font-mono text-mono-sm text-light-on-surface tabular-nums">@rupiah($tersalurkan)</p></div>
            <div class="rounded bg-light-surface-container-low p-3"><p class="font-label text-label-md text-light-on-surface-variant">Sisa dana</p><p id="r-sisa" class="font-mono text-mono-sm text-light-on-surface tabular-nums">@rupiah($terkumpul - $tersalurkan)</p></div>
            <div class="rounded bg-light-surface-container-low p-3"><p class="font-label text-label-md text-light-on-surface-variant">Donatur</p><p class="font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $jumlahDonatur }}</p></div>
            <div class="rounded bg-light-surface-container-low p-3"><p class="font-label text-label-md text-light-on-surface-variant">Sisa waktu</p><p class="font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $aktif ? $kampanye->sisaHari().' hari' : 'Selesai' }}</p></div>
        </div>

        @if($aktif)
            @if(auth()->check() && auth()->user()->isAdmin())
                <button class="btn btn-outline w-full" disabled>Admin tidak dapat berdonasi</button>
            @else
                <a href="{{ $urlDonasi }}" class="btn btn-primary w-full py-3">
                    <span class="material-symbols-outlined icon-fill text-[18px]">favorite</span> Donasi Sekarang
                </a>
                @guest<p class="font-body text-body-sm text-light-on-surface-variant text-center">Anda perlu masuk atau mendaftar terlebih dahulu.</p>@endguest
            @endif
        @else
            <button class="btn btn-outline w-full" disabled>Kampanye telah selesai</button>
        @endif

        <p class="font-body text-body-sm text-light-on-surface-variant text-center inline-flex items-center justify-center gap-1">
            <span class="material-symbols-outlined text-[16px]">sync</span> Diperbarui otomatis · terakhir <span id="r-waktu">-</span>
        </p>
    </aside>
</div>

{{-- Modal Lightbox Bukti Penyaluran Responsif --}}
<div id="modal-bukti" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4 backdrop-blur-sm" role="dialog" aria-modal="true">
    <div class="relative w-full max-w-3xl rounded-lg bg-light-surface-container-lowest p-3 sm:p-4 shadow-xl flex flex-col gap-3">
        <div class="flex items-center justify-between gap-2">
            <p id="modal-bukti-judul" class="font-title text-title-sm text-light-on-surface truncate">Bukti Penyaluran Dana</p>
            <div class="flex items-center gap-2 shrink-0">
                <a id="modal-bukti-link" href="#" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                    <span class="material-symbols-outlined text-[16px]">open_in_new</span> Buka Asli
                </a>
                <button type="button" id="modal-bukti-tutup" class="btn btn-outline btn-sm" aria-label="Tutup">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        </div>
        <div class="max-h-[75vh] overflow-auto rounded bg-light-surface-container-high flex items-center justify-center">
            <img id="modal-bukti-img" src="" alt="Bukti penyaluran" class="w-full h-auto max-h-[72vh] object-contain">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const API = '{{ url('/api') }}', STORAGE_URL = '{{ asset('storage') }}', ID = {{ $kampanye->id }}, TARGET = {{ (float) $kampanye->target_dana }};
    let terakhirPenyaluran = '';

    function fmtRupiah(angka) {
        return 'Rp ' + Math.round(Number(angka) || 0).toLocaleString('id-ID');
    }

    function escHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    // Tab
    document.querySelectorAll('[data-tab]').forEach(b => b.addEventListener('click', () => {
        document.querySelectorAll('[data-tab]').forEach(x => x.classList.toggle('chip-on', x === b));
        ['tentang', 'penyaluran', 'donatur'].forEach(n => document.getElementById('pane-' + n).classList.toggle('hidden', n !== b.dataset.tab));
    }));

    // Modal Lightbox
    const modalBukti = document.getElementById('modal-bukti');
    const modalImg = document.getElementById('modal-bukti-img');
    const modalJudul = document.getElementById('modal-bukti-judul');
    const modalLink = document.getElementById('modal-bukti-link');

    function bukaBukti(url, judul) {
        if (!url) return;
        modalImg.src = url;
        modalLink.href = url;
        modalJudul.textContent = judul || 'Bukti Penyaluran Dana';
        modalBukti.classList.remove('hidden');
        modalBukti.classList.add('flex');
    }

    function tutupBukti() {
        modalBukti.classList.add('hidden');
        modalBukti.classList.remove('flex');
        modalImg.src = '';
    }

    document.addEventListener('click', (e) => {
        const tombolBukti = e.target.closest('[data-buka-bukti]');
        if (tombolBukti) {
            bukaBukti(tombolBukti.dataset.bukaBukti, tombolBukti.dataset.judulBukti);
        }
    });

    document.getElementById('modal-bukti-tutup')?.addEventListener('click', tutupBukti);
    modalBukti?.addEventListener('click', (e) => { if (e.target === modalBukti) tutupBukti(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') tutupBukti(); });

    function normalisasiUrlBukti(raw) {
        if (!raw) return '';
        const idxData = raw.indexOf('data:image/');
        if (idxData !== -1) return raw.slice(idxData);
        if (raw.startsWith('http://') || raw.startsWith('https://') || raw.startsWith('/')) return raw;
        return STORAGE_URL.replace(/\/$/, '') + '/' + raw.replace(/^storage\//, '');
    }

    function tampilkanPenyaluran(list) {
        const box = document.getElementById('daftar-penyaluran');
        if (!Array.isArray(list)) return;
        if (!list.length) {
            box.innerHTML = '<li class="font-body text-body-md text-light-on-surface-variant">Belum ada penyaluran dana. Dana akan disalurkan setelah donasi terverifikasi.</li>';
            return;
        }
        box.innerHTML = list.map(p => {
            const urlBukti = normalisasiUrlBukti(p.bukti || p.bukti_url || p.bukti_penyaluran);
            const judulBukti = `Penyaluran ${fmtRupiah(p.nominal)} - ${p.penerima_manfaat || ''}`;
            return `
            <li class="flex flex-col sm:flex-row gap-3.5 py-4 first:pt-0 last:pb-0">
                ${urlBukti ? `
                <button type="button"
                        data-buka-bukti="${escHtml(urlBukti)}"
                        data-judul-bukti="${escHtml(judulBukti)}"
                        class="group relative w-full sm:w-28 aspect-video sm:aspect-square shrink-0 overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-high cursor-pointer text-left">
                    <img src="${escHtml(urlBukti)}"
                         alt="Bukti penyaluran"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-200 group-hover:scale-105"
                         onerror="this.outerHTML='<div class=\\'w-full h-full flex flex-col items-center justify-center text-light-outline p-2 text-center\\'><span class=\\'material-symbols-outlined text-[24px]\\'>image_not_supported</span><span class=\\'text-[11px]\\'>Foto belum tersedia</span></div>'">
                    <span class="absolute bottom-1.5 right-1.5 rounded bg-black/65 px-1.5 py-0.5 text-[11px] text-white inline-flex items-center gap-0.5">
                        <span class="material-symbols-outlined text-[13px]">zoom_in</span> Lihat
                    </span>
                </button>` : ''}
                <div class="flex flex-col gap-1 min-w-0 flex-1">
                    <span class="font-body text-body-sm text-light-on-surface-variant">${escHtml(p.tanggal)}</span>
                    <span class="font-mono text-mono-md text-light-primary tabular-nums">${fmtRupiah(p.nominal)}</span>
                    <span class="font-body text-body-md text-light-on-surface">Diterima oleh <strong>${escHtml(p.penerima_manfaat)}</strong></span>
                    ${p.keterangan ? `<span class="font-body text-body-sm text-light-on-surface-variant whitespace-pre-line">${escHtml(p.keterangan)}</span>` : ''}
                </div>
            </li>`;
        }).join('');
    }

    async function segarkan() {
        try {
            const h = { headers: { Accept: 'application/json' } };
            const [r1, r2] = await Promise.all([
                fetch(`${API}/kampanye/${ID}/ringkasan`, h),
                fetch(`${API}/kampanye/${ID}/penyaluran`, h)
            ]);

            if (r1.ok) {
                const d = await r1.json();
                if (typeof d.dana_terkumpul !== 'undefined') {
                    const terkumpul = Number(d.dana_terkumpul) || 0;
                    const tersalurkan = Number(d.dana_tersalurkan) || 0;
                    const sisa = typeof d.sisa_dana !== 'undefined' ? (Number(d.sisa_dana) || 0) : (terkumpul - tersalurkan);
                    const pct = TARGET > 0 ? Math.min(100, Math.round(terkumpul / TARGET * 100)) : 0;

                    document.getElementById('r-terkumpul').textContent = fmtRupiah(terkumpul);
                    document.getElementById('r-tersalurkan').textContent = fmtRupiah(tersalurkan);
                    document.getElementById('r-sisa').textContent = fmtRupiah(sisa);
                    document.getElementById('r-pct').textContent = pct;
                    document.getElementById('r-bar').style.width = pct + '%';
                    if (d.diperbarui && !isNaN(new Date(d.diperbarui))) {
                        document.getElementById('r-waktu').textContent = new Date(d.diperbarui).toLocaleTimeString('id-ID');
                    }
                }
            }

            if (r2.ok) {
                const list = await r2.json();
                if (Array.isArray(list)) {
                    const json = JSON.stringify(list);
                    if (json !== terakhirPenyaluran) {
                        terakhirPenyaluran = json;
                        tampilkanPenyaluran(list);
                    }
                }
            }
        } catch (e) {}
    }
    segarkan();
    setInterval(segarkan, 5000);
</script>
@endpush
