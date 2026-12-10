@extends('layouts.portal')
@section('title', 'Cara Donasi')

@section('content')
<section class="flex flex-col gap-2">
    <h1 class="font-headline text-headline-md">Cara Berdonasi</h1>
    <p class="font-body text-body-md text-light-on-surface-variant max-w-2xl">Berdonasi hanya butuh beberapa menit. Setiap donasi tercatat dan dapat Anda pantau hingga sampai ke penerima manfaat.</p>
</section>

<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach([
        ['1', 'search',        'Pilih Kampanye', 'Telusuri daftar kampanye lalu pilih program yang ingin Anda dukung.'],
        ['2', 'payments',      'Tentukan Nominal', 'Pilih atau ketik nominal donasi, lalu tekan Bayar Sekarang.'],
        ['3', 'task_alt',      'Bayar', 'Pilih QRIS, Virtual Account, atau e-wallet di jendela pembayaran. Donasi tercatat otomatis.'],
        ['4', 'monitoring',    'Pantau Dampak', 'Lihat dana terkumpul, sisa dana, dan laporan penyaluran lengkap dengan bukti.'],
    ] as [$no, $ikon, $judul, $isi])
        <article class="card p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <span class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center font-title text-title-md">{{ $no }}</span>
                <span class="material-symbols-outlined text-[28px] text-light-primary">{{ $ikon }}</span>
            </div>
            <h2 class="font-title text-title-md">{{ $judul }}</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $isi }}</p>
        </article>
    @endforeach
</section>

<section class="card p-6 flex flex-col gap-3">
    <span class="badge badge-success self-start"><span class="material-symbols-outlined icon-fill text-[16px]">bolt</span> Pembayaran Otomatis</span>
    <h2 class="font-headline text-headline-sm">Satu jendela, banyak pilihan bayar</h2>
    <ul class="flex flex-col gap-2 font-body text-body-md text-light-on-surface-variant">
        <li class="flex gap-2"><span class="material-symbols-outlined text-[20px] text-light-primary">check</span> Pilih QRIS, Virtual Account bank, atau e-wallet.</li>
        <li class="flex gap-2"><span class="material-symbols-outlined text-[20px] text-light-primary">check</span> Tidak perlu mengunggah bukti pembayaran.</li>
        <li class="flex gap-2"><span class="material-symbols-outlined text-[20px] text-light-primary">check</span> Donasi tercatat otomatis setelah pembayaran berhasil.</li>
        <li class="flex gap-2"><span class="material-symbols-outlined text-[20px] text-light-primary">check</span> Belum selesai membayar? Lanjutkan kapan saja dari halaman Donasi Saya.</li>
    </ul>
</section>

<section class="flex flex-col gap-3">
    <h2 class="font-headline text-headline-sm">Pertanyaan Umum</h2>
    @foreach([
        ['Apakah donasi saya benar-benar tercatat?', 'Ya. Setiap donasi terverifikasi menambah dana terkumpul di kampanye secara langsung, dan dapat Anda lihat di halaman kampanye serta Donasi Saya.'],
        ['Bagaimana saya tahu dana sudah disalurkan?', 'Buka halaman kampanye lalu tab Laporan Penyaluran. Admin mencatat penerima manfaat, nominal, dan foto bukti penyaluran.'],
        ['Berapa nominal minimal donasi?', 'Nominal minimal donasi adalah Rp 10.000.'],
        ['Pembayaran saya gagal atau kedaluwarsa, apa yang harus dilakukan?', 'Buka halaman Donasi Saya lalu tekan Coba lagi untuk membuat pembayaran baru.'],
    ] as [$tanya, $jawab])
        <details class="card px-5 py-4 group">
            <summary class="flex items-center justify-between gap-3 cursor-pointer list-none [&::-webkit-details-marker]:hidden font-title text-title-sm">
                {{ $tanya }}
                <span class="material-symbols-outlined text-light-primary transition-transform group-open:rotate-180">expand_more</span>
            </summary>
            <p class="font-body text-body-md text-light-on-surface-variant mt-3">{{ $jawab }}</p>
        </details>
    @endforeach
</section>

<section class="bg-light-primary text-light-on-primary rounded-md p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h2 class="font-headline text-headline-sm">Siap berbagi kebaikan?</h2>
        <p class="font-body text-body-md opacity-95">Pilih kampanye dan mulai berdonasi sekarang.</p>
    </div>
    <a href="{{ route('portal.kampanye.index') }}" class="inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined icon-fill text-[18px]">favorite</span> Mulai Berdonasi
    </a>
</section>
@endsection
