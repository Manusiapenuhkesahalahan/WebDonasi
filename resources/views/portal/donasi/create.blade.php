@extends('layouts.portal')
@section('title', 'Buat Donasi')

@section('content')
<div class="max-w-2xl mx-auto flex flex-col gap-6">
    <div class="flex flex-col gap-1">
        <a href="{{ url()->previous() }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-primary hover:underline w-fit mb-1">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali
        </a>
        <h1 class="font-headline text-headline-md">Mulai Berdonasi</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Pilih program kebaikan dan tentukan nominal donasi Anda.</p>
    </div>

    @if($errors->any())
        <div class="px-4 py-3 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(!$otomatis)
        <div class="px-4 py-3 rounded-md bg-warning-container text-on-warning-container font-body text-body-sm">
            Konfigurasi pembayaran otomatis Midtrans belum aktif. Periksa <code>MIDTRANS_CLIENT_KEY</code> dan <code>MIDTRANS_SERVER_KEY</code>.
        </div>
    @endif

    <form id="form-donasi" action="{{ route('donatur.donasi.otomatis') }}" method="POST" class="card p-5 sm:p-8 flex flex-col gap-5">
        @csrf

        <div class="flex flex-col gap-1.5">
            <label for="kampanye_id" class="font-label text-label-lg">Pilih Kampanye</label>
            <select id="kampanye_id" name="kampanye_id" required class="input w-full">
                <option value="">-- Pilih Program Kampanye --</option>
                @foreach($kampanye as $k)
                    <option value="{{ $k->id }}" @selected(old('kampanye_id', $dipilih) == $k->id)>
                        {{ $k->judul }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-2">
            <label for="nominal" class="font-label text-label-lg">Nominal Donasi (Rp)</label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @foreach([25000, 50000, 100000, 500000] as $preset)
                    <button type="button" data-nominal="{{ $preset }}" class="btn btn-outline btn-sm justify-center">
                        Rp {{ number_format($preset, 0, ',', '.') }}
                    </button>
                @endforeach
            </div>
            <input type="number" id="nominal" name="nominal" min="10000" step="1000"
                   value="{{ old('nominal', 50000) }}" required
                   placeholder="Minimal Rp 10.000" class="input w-full mt-1">
            <span class="font-body text-body-sm text-light-on-surface-variant">Minimal donasi Rp 10.000.</span>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="catatan" class="font-label text-label-lg">Doa atau Dukungan <span class="font-normal text-light-on-surface-variant">(Opsional)</span></label>
            <textarea id="catatan" name="catatan" rows="3" placeholder="Tuliskan doa atau pesan baik Anda..." class="input w-full">{{ old('catatan') }}</textarea>
        </div>

        <button type="submit" id="btn-bayar" class="btn btn-primary w-full py-3.5 justify-center" @disabled(!$otomatis)>
            <span class="material-symbols-outlined icon-fill text-[20px]">volunteer_activism</span>
            <span id="btn-bayar-teks">Lanjutkan Pembayaran</span>
        </button>
    </form>
</div>
@endsection

@push('scripts')
@if($otomatis)
<script src="{{ config('midtrans.snap_js') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
@endif
<script>
(function () {
    const inputNominal = document.getElementById('nominal');
    document.querySelectorAll('[data-nominal]').forEach(btn => {
        btn.addEventListener('click', () => {
            inputNominal.value = btn.dataset.nominal;
        });
    });

    const form = document.getElementById('form-donasi');
    const btnBayar = document.getElementById('btn-bayar');
    const btnTeks = document.getElementById('btn-bayar-teks');

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!window.snap) {
            alert('Jendela pembayaran Midtrans gagal dimuat. Periksa koneksi internet Anda.');
            return;
        }

        btnBayar.disabled = true;
        btnTeks.textContent = 'Memproses...';

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value
                },
                body: new FormData(form)
            });

            const data = await res.json();
            if (!res.ok || !data.snap_token) {
                const pesan = data.message || (data.errors ? Object.values(data.errors).flat().join('\n') : 'Gagal membuat transaksi.');
                alert(pesan);
                btnBayar.disabled = false;
                btnTeks.textContent = 'Lanjutkan Pembayaran';
                return;
            }

            window.snap.pay(data.snap_token, {
                onSuccess: () => window.location.href = '{{ route('donatur.dashboard') }}',
                onPending: () => window.location.href = '{{ route('donatur.dashboard', ['bayar' => 1]) }}',
                onError: () => {
                    alert('Pembayaran gagal diproses.');
                    btnBayar.disabled = false;
                    btnTeks.textContent = 'Lanjutkan Pembayaran';
                },
                onClose: () => window.location.href = '{{ route('donatur.dashboard', ['bayar' => 1]) }}'
            });
        } catch (err) {
            alert('Terjadi gangguan jaringan saat menghubungi server.');
            btnBayar.disabled = false;
            btnTeks.textContent = 'Lanjutkan Pembayaran';
        }
    });
})();
</script>
@endpush
