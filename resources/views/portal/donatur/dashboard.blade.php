@extends('layouts.portal')
@section('title', 'Donasi Saya')

@section('content')
@php
    $tab = [
        ''              => ['Semua',          $hitung['semua']],
        'terverifikasi' => ['Berhasil',       $hitung['terverifikasi']],
        'menunggu'      => ['Menunggu Bayar', $hitung['menunggu']],
        'ditolak'       => ['Gagal',          $hitung['ditolak']],
    ];
@endphp

{{-- Ringkasan --}}
<section class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-stretch">
    <div class="lg:col-span-2 bg-light-primary text-light-on-primary rounded-md p-5 sm:p-8 flex flex-col justify-between gap-5 relative overflow-hidden">
        <span class="material-symbols-outlined icon-fill absolute -right-3 -bottom-6 text-[180px] opacity-10 select-none">receipt_long</span>
        <div class="flex flex-col gap-1 relative">
            <span class="font-body text-body-sm opacity-90">Total donasi berhasil</span>
            <span class="font-headline text-headline-md sm:text-display-lg-mobile tabular-nums">@rupiah($total)</span>
            <span class="font-body text-body-sm opacity-90">Mendukung {{ $jumlahKampanye }} kampanye · terima kasih, {{ \Illuminate\Support\Str::words(auth()->user()->nama, 1, '') }}!</span>
        </div>
        <div class="flex flex-wrap gap-2.5 relative">
            <a href="{{ route('donatur.donasi.create') }}" class="inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined icon-fill text-[18px]">favorite</span> Donasi Baru
            </a>
        </div>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-1 gap-4">
        <article class="card p-4 sm:p-5 flex items-center gap-3">
            <span class="w-10 h-10 rounded bg-warning-container text-on-warning-container flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[22px]">hourglass_top</span></span>
            <div class="flex flex-col"><span class="font-headline text-title-lg tabular-nums">{{ $hitung['menunggu'] }}</span><span class="font-body text-body-sm text-light-on-surface-variant">Menunggu pembayaran</span></div>
        </article>
        <article class="card p-4 sm:p-5 flex items-center gap-3">
            <span class="w-10 h-10 rounded bg-success-container text-on-success-container flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[22px]">verified</span></span>
            <div class="flex flex-col"><span class="font-headline text-title-lg tabular-nums">{{ $hitung['terverifikasi'] }}</span><span class="font-body text-body-sm text-light-on-surface-variant">Donasi berhasil</span></div>
        </article>
    </div>
</section>

{{-- Pemberitahuan --}}
@if(session('sukses'))
    <div class="flex items-center gap-3 px-4 py-3 rounded-md bg-success-container text-on-success-container">
        <span class="material-symbols-outlined icon-fill text-[22px]">check_circle</span>
        <p class="font-body text-body-sm font-medium">{{ session('sukses') }}</p>
    </div>
@endif

@if(session('error'))
    <div class="flex items-center gap-3 px-4 py-3 rounded-md bg-light-error-container text-light-on-error-container">
        <span class="material-symbols-outlined icon-fill text-[22px]">error</span>
        <p class="font-body text-body-sm font-medium">{{ session('error') }}</p>
    </div>
@endif

@if(($jumlahDihapus ?? 0) > 0)
    <div class="flex items-center gap-3 px-4 py-3 rounded-md bg-light-surface-container text-light-on-surface">
        <span class="material-symbols-outlined text-[22px] text-light-on-surface-variant">auto_delete</span>
        <p class="font-body text-body-sm text-light-on-surface-variant">
            {{ $jumlahDihapus }} tagihan donasi yang melewati batas waktu pembayaran telah dihapus otomatis.
        </p>
    </div>
@endif

<div id="banner-konfirmasi" class="{{ request('bayar') && $adaOtomatisMenunggu ? 'flex' : 'hidden' }} items-center gap-3 px-4 py-3 rounded-md bg-light-surface-container text-light-on-surface">
    <span class="material-symbols-outlined text-[22px] text-light-primary animate-spin">progress_activity</span>
    <div>
        <p class="font-title text-title-sm">Mengonfirmasi pembayaran Anda...</p>
        <p class="font-body text-body-sm text-light-on-surface-variant">Status diperbarui otomatis setelah pembayaran selesai tanpa menutup jendela pembayaran.</p>
    </div>
</div>

@if($hitung['menunggu'] > 0)
    <div class="flex items-start gap-3 px-4 py-3 rounded-md bg-warning-container text-on-warning-container">
        <span class="material-symbols-outlined icon-fill text-[22px]">hourglass_top</span>
        <div><p class="font-title text-title-sm">{{ $hitung['menunggu'] }} donasi menunggu pembayaran</p>
            <p class="font-body text-body-sm">Selesaikan pembayaran lewat tombol Lanjutkan pembayaran sebelum batas waktu berakhir, atau hapus jika ingin membatalkannya.</p></div>
    </div>
@endif
@if($hitung['ditolak'] > 0)
    <div class="flex flex-wrap items-center gap-3 px-4 py-3 rounded-md bg-light-error-container text-light-on-error-container">
        <span class="material-symbols-outlined icon-fill text-[22px]">error</span>
        <div class="flex-1"><p class="font-title text-title-sm">{{ $hitung['ditolak'] }} pembayaran gagal</p>
            <p class="font-body text-body-sm">Pembayaran tidak selesai atau kedaluwarsa. Silakan coba berdonasi kembali atau hapus riwayat gagal.</p></div>
        <a href="{{ route('donatur.dashboard', ['status' => 'ditolak']) }}#riwayat" class="btn btn-sm btn-danger !bg-white/60">Lihat</a>
    </div>
@endif

{{-- Riwayat --}}
<section id="riwayat" class="flex flex-col gap-4 scroll-mt-24">
    <div class="flex flex-col gap-1">
        <h2 class="font-headline text-headline-sm">Riwayat Donasi</h2>
        <p class="font-body text-body-sm text-light-on-surface-variant">Ikuti status setiap donasi Anda dari sini.</p>
    </div>

    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
        @foreach($tab as $kode => [$label, $jumlah])
            <a href="{{ route('donatur.dashboard', $kode ? ['status' => $kode] : []) }}#riwayat"
               class="chip {{ ($status ?? '') === $kode ? 'chip-on' : '' }}">{{ $label }} ({{ $jumlah }})</a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        @forelse($data as $d)
            @php
                $s = $d->status_verifikasi;
                $langkah = [
                    ['Dikirim', 'done'],
                    ['Menunggu pembayaran', $s === 'menunggu' ? 'now' : 'done'],
                    [$s === 'ditolak' ? 'Gagal' : 'Berhasil', $s === 'menunggu' ? 'todo' : ($s === 'ditolak' ? 'bad' : 'done')],
                ];
                $warna = ['done' => 'text-success', 'now' => 'text-warning', 'todo' => 'text-light-outline', 'bad' => 'text-light-error'];
                $ikon  = ['done' => 'check_circle', 'now' => 'hourglass_top', 'todo' => 'radio_button_unchecked', 'bad' => 'cancel'];
            @endphp
            <article class="card overflow-hidden flex flex-col sm:flex-row">
                <div class="sm:w-40 shrink-0 aspect-[16/7] sm:aspect-auto bg-light-surface-container-high relative">
                    @if($d->kampanye->gambar_url)
                        <img src="{{ $d->kampanye->gambar_url }}" alt="" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center text-light-outline"><span class="material-symbols-outlined text-[32px]">volunteer_activism</span></div>
                    @endif
                </div>
                <div class="p-4 flex flex-col gap-3 flex-1 min-w-0">
                    <header class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('portal.kampanye.show', $d->kampanye) }}" class="font-title text-title-sm text-light-on-surface hover:text-light-primary line-clamp-2">{{ $d->kampanye->judul }}</a>
                            <p class="font-mono text-mono-sm text-light-on-surface-variant mt-0.5">{{ $d->kode }} · {{ $d->tanggal_donasi->translatedFormat('d M Y') }}</p>
                        </div>
                        <x-status :s="$s" />
                    </header>

                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-mono-md text-light-primary tabular-nums">@rupiah($d->nominal)</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $d->metode_pembayaran }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        @foreach($langkah as [$teks, $st])
                            <span class="inline-flex items-center gap-1 font-label text-label-md {{ $warna[$st] }}">
                                <span class="material-symbols-outlined text-[16px] {{ $st !== 'todo' ? 'icon-fill' : '' }}">{{ $ikon[$st] }}</span>{{ $teks }}
                            </span>
                        @endforeach
                    </div>

                    @if($s === 'menunggu' && $d->created_at)
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            Batas pembayaran: <strong>{{ $d->created_at->copy()->addMinutes($batasMenitBayar ?? 1440)->translatedFormat('d M Y, H:i') }}</strong>
                        </p>
                    @endif

                    @if($s === 'ditolak')
                        <p class="font-body text-body-sm px-3 py-2 rounded bg-light-error-container text-light-on-error-container">
                            <strong>Keterangan:</strong> {{ $d->catatan ?: 'Pembayaran tidak berhasil. Silakan coba lagi.' }}
                        </p>
                    @endif

                    <footer class="flex flex-wrap gap-2 mt-auto">
                        @if($d->bukti_pembayaran)
                            <a href="{{ asset('storage/'.$d->bukti_pembayaran) }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm"><span class="material-symbols-outlined text-[16px]">image</span> Bukti</a>
                        @endif
                        <a href="{{ route('portal.kampanye.show', $d->kampanye) }}" class="btn btn-outline btn-sm"><span class="material-symbols-outlined text-[16px]">monitoring</span> Pantau</a>
                        @if($s === 'menunggu' && $d->order_id && $d->snap_token && $otomatis)
                            <button type="button"
                                    data-snap="{{ $d->snap_token }}"
                                    data-cek-url="{{ route('donatur.donasi.cek-status', $d->id) }}"
                                    class="btn btn-primary btn-sm">
                                <span class="material-symbols-outlined text-[16px]">bolt</span> Lanjutkan pembayaran
                            </button>
                        @endif
                        @if($s === 'ditolak' && $d->kampanye->status === 'aktif')
                            <a href="{{ route('donatur.donasi.create', ['kampanye' => $d->kampanye->id]) }}" class="btn btn-primary btn-sm"><span class="material-symbols-outlined text-[16px]">refresh</span> Coba lagi</a>
                        @endif
                        @if($s !== 'terverifikasi')
                            <form method="POST"
                                  action="{{ route('donatur.donasi.destroy', $d->id) }}"
                                  onsubmit="return confirm('Hapus riwayat pembayaran {{ $d->kode }}?')"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline btn-sm text-light-error hover:bg-light-error-container/50">
                                    <span class="material-symbols-outlined text-[16px]">delete</span> Hapus
                                </button>
                            </form>
                        @endif
                    </footer>
                </div>
            </article>
        @empty
            <div class="xl:col-span-2 card p-10 text-center flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-[44px] text-light-primary">{{ $status ? 'filter_alt_off' : 'favorite' }}</span>
                @if($status)
                    <p class="font-title text-title-md">Tidak ada donasi dengan status ini</p>
                    <a href="{{ route('donatur.dashboard') }}#riwayat" class="btn btn-outline btn-sm mt-1">Tampilkan semua</a>
                @else
                    <p class="font-title text-title-md">Anda belum berdonasi</p>
                    <p class="font-body text-body-md text-light-on-surface-variant">Pilih kampanye di bawah, lalu bayar lewat QRIS, Virtual Account, atau e-wallet.</p>
                    <a href="{{ route('donatur.donasi.create') }}" class="btn btn-primary mt-1">Mulai Berdonasi</a>
                @endif
            </div>
        @endforelse
    </div>
    {{ $data->fragment('riwayat')->links() }}
</section>

{{-- Kampanye --}}
<section class="flex flex-col gap-4">
    <div class="flex items-end justify-between gap-3">
        <div class="flex flex-col gap-0.5">
            <h2 class="font-headline text-headline-sm">Kampanye yang bisa Anda dukung</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Dana terkumpul diperbarui otomatis.</p>
        </div>
        <a href="{{ route('portal.kampanye.index') }}" class="font-label text-label-lg text-light-primary hover:underline whitespace-nowrap">Lihat semua</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        @forelse($kampanye as $k)
            @include('portal._kartu', ['k' => $k])
        @empty
            <div class="md:col-span-2 lg:col-span-3 card p-10 text-center text-light-on-surface-variant">Belum ada kampanye aktif saat ini.</div>
        @endforelse
    </div>
</section>
@endsection

@push('scripts')
@if($otomatis)
<script src="{{ config('midtrans.snap_js') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
@endif
@include('portal._poll_kartu')
<script>
(function () {
    let pollingTimer = null;
    const banner = document.getElementById('banner-konfirmasi');

    function tampilkanBanner(tampil) {
        if (!banner) return;
        banner.classList.toggle('hidden', !tampil);
        banner.classList.toggle('flex', tampil);
    }

    function mulaiCekStatus(cekUrl) {
        if (!cekUrl) return;
        if (pollingTimer) clearInterval(pollingTimer);

        tampilkanBanner(true);

        pollingTimer = setInterval(async () => {
            try {
                const res = await fetch(cekUrl, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!res.ok) return;

                const json = await res.json();

                // Redirect otomatis jika sudah dibayar, gagal, atau melewati batas waktu & terhapus otomatis
                if (json.status === 'terverifikasi' || json.status === 'ditolak' || json.status === 'expired_deleted') {
                    clearInterval(pollingTimer);
                    window.location.href = '{{ route('donatur.dashboard') }}';
                }
            } catch (e) {
                // Abaikan gangguan jaringan sementara agar popup tetap terbuka
            }
        }, 4000);
    }

    document.querySelectorAll('[data-snap]').forEach(tombol => {
        tombol.addEventListener('click', (e) => {
            e.preventDefault();
            if (!window.snap) {
                alert('Jendela pembayaran gagal dimuat. Periksa koneksi internet.');
                return;
            }

            const cekUrl = tombol.dataset.cekUrl;
            mulaiCekStatus(cekUrl);

            window.snap.pay(tombol.dataset.snap, {
                onSuccess: function () {
                    if (pollingTimer) clearInterval(pollingTimer);
                    window.location.href = '{{ route('donatur.dashboard') }}';
                },
                onPending: function () {
                    // Dibiarkan kosong agar popup QRIS/VA tetap terbuka sampai selesai atau ditutup manual
                },
                onError: function () {
                    if (pollingTimer) clearInterval(pollingTimer);
                    tampilkanBanner(false);
                    alert('Terjadi kesalahan saat memproses pembayaran.');
                },
                onClose: function () {
                    if (pollingTimer) clearInterval(pollingTimer);
                    tampilkanBanner(false);
                    window.history.replaceState({}, document.title, '{{ route('donatur.dashboard') }}');
                }
            });
        });
    });

    @if($adaOtomatisMenunggu && request('bayar'))
        const tombolMenunggu = document.querySelector('[data-cek-url]');
        if (tombolMenunggu) {
            mulaiCekStatus(tombolMenunggu.dataset.cekUrl);
        }
    @endif
})();
</script>
@endpush
