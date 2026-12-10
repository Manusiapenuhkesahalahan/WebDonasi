@extends('layouts.app')
@section('title', 'Penyaluran Dana')
@section('subtitle', 'Catat distribusi dana ke penerima manfaat dan unggah bukti penyaluran')

@section('content')
<section class="grid grid-cols-1 md:grid-cols-3 gap-5">
    <article class="card p-6 flex flex-col gap-2">
        <h2 class="font-title text-title-sm text-light-on-surface-variant">Saldo Siap Salur</h2>
        <p class="font-headline text-headline-sm tabular-nums">@rupiah($stat['saldo'])</p>
        <p class="font-body text-body-sm text-light-on-surface-variant">Dari {{ $stat['kampanye'] }} kampanye terverifikasi</p>
    </article>
    <article class="card p-6 flex flex-col gap-2">
        <h2 class="font-title text-title-sm text-light-on-surface-variant">Total Sudah Disalurkan</h2>
        <p class="font-headline text-headline-sm tabular-nums">@rupiah($stat['tersalurkan'])</p>
        <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ number_format($stat['rasio'], 1, ',', '.') }}% rasio penyaluran transparan</p>
    </article>
    <article class="card p-6 flex flex-col gap-2">
        <h2 class="font-title text-title-sm text-light-on-surface-variant">Penyaluran Bulan Ini</h2>
        <p class="font-headline text-headline-sm tabular-nums">@rupiah($stat['bulanIni'])</p>
        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['dokumen'] }} dokumen bukti terunggah</p>
    </article>
</section>

<section class="flex flex-col gap-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-headline text-headline-sm">Riwayat Penyaluran</h2>
        <a href="{{ route('admin.penyaluran.create') }}" class="btn btn-primary btn-sm"><span class="material-symbols-outlined text-[18px]">add</span> Catat Penyaluran Baru</a>
    </div>
    <div class="w-full overflow-x-auto card">
        <table class="w-full text-left border-collapse min-w-[720px]">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                <tr>
                    <th class="th">ID &amp; Tanggal</th><th class="th">Program Kampanye</th><th class="th">Penerima Manfaat</th>
                    <th class="th text-right">Nominal</th><th class="th">Bukti</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse($data as $p)
                    <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <td class="px-5 py-4">
                            <div class="flex flex-col">
                                <span class="font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $p->kode }}</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $p->tanggal->translatedFormat('d M Y') }}</span>
                            </div>
                        </td>
                        <td class="td">{{ \Illuminate\Support\Str::limit($p->kampanye->judul, 38) }}</td>
                        <td class="px-5 py-4">
                            <div class="flex flex-col">
                                <span class="font-body text-body-md text-light-on-surface">{{ $p->penerima_manfaat }}</span>
                                @if($p->keterangan)<span class="font-body text-body-sm text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($p->keterangan, 50) }}</span>@endif
                            </div>
                        </td>
                        <td class="px-5 py-4 text-right"><span class="money">@rupiah($p->nominal)</span></td>
                        <td class="px-5 py-4">
                            <a href="{{ asset('storage/'.$p->bukti_penyaluran) }}" target="_blank" rel="noopener" class="badge badge-success hover:opacity-80">
                                <span class="material-symbols-outlined text-[14px]">attach_file</span> Terunggah
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center font-body text-body-md text-light-on-surface-variant">Belum ada penyaluran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $data->links() }}
</section>
@endsection
