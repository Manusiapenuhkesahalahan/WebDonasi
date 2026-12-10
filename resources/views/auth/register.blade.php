@extends('layouts.auth')
@section('title', 'Daftar')

@section('content')
<div class="flex flex-col gap-1.5">
    <h1 class="font-headline text-headline-md">Buat akun donatur</h1>
    <p class="font-body text-body-md text-light-on-surface-variant">Gratis dan hanya butuh satu menit.</p>
</div>

<form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
    @csrf
    <div class="flex flex-col gap-2">
        <label class="lbl" for="nama">Nama lengkap</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama') }}" class="field" required autofocus autocomplete="name">
    </div>
    <div class="flex flex-col gap-2">
        <label class="lbl" for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="field" required autocomplete="email">
    </div>
    <div class="flex flex-col gap-2">
        <label class="lbl" for="telp">Nomor WhatsApp <span class="font-body text-body-sm text-light-on-surface-variant">(opsional)</span></label>
        <input id="telp" type="tel" name="no_telepon" value="{{ old('no_telepon') }}" maxlength="15" placeholder="08xxxxxxxxxx" class="field" autocomplete="tel">
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="flex flex-col gap-2">
            <label class="lbl" for="password">Kata sandi</label>
            <input id="password" type="password" name="password" minlength="8" class="field" required autocomplete="new-password">
            <span class="font-body text-body-sm text-light-on-surface-variant">Minimal 8 karakter.</span>
        </div>
        <div class="flex flex-col gap-2">
            <label class="lbl" for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="field" required autocomplete="new-password">
        </div>
    </div>
    <label class="inline-flex items-start gap-2.5 font-body text-body-sm text-light-on-surface-variant">
        <input type="checkbox" required class="mt-0.5 rounded border-light-outline text-light-primary focus:ring-light-primary">
        Saya menyetujui bahwa data saya digunakan untuk keperluan pencatatan donasi.
    </label>
    <button class="btn btn-primary w-full py-3">Daftar</button>
</form>

<p class="font-body text-body-md text-light-on-surface-variant text-center">
    Sudah punya akun? <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:underline">Masuk</a>
</p>
@endsection
