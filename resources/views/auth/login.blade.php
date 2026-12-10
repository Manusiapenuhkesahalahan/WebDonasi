@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
<div class="flex flex-col gap-1.5">
    <h1 class="font-headline text-headline-md">Masuk ke akun Anda</h1>
    <p class="font-body text-body-md text-light-on-surface-variant">Donatur dan Admin Yayasan masuk melalui halaman ini.</p>
</div>

<form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
    @csrf
    <div class="flex flex-col gap-2">
        <label class="lbl" for="email">Email</label>
        <div class="relative">
            <span class="material-symbols-outlined text-[20px] text-light-outline absolute left-3 top-1/2 -translate-y-1/2">mail</span>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="field !pl-10" required autofocus autocomplete="email">
        </div>
    </div>
    <div class="flex flex-col gap-2">
        <label class="lbl" for="password">Kata sandi</label>
        <div class="relative">
            <span class="material-symbols-outlined text-[20px] text-light-outline absolute left-3 top-1/2 -translate-y-1/2">lock</span>
            <input id="password" type="password" name="password" placeholder="Kata sandi Anda" class="field !pl-10 !pr-11" required autocomplete="current-password">
            <button type="button" onclick="const i=document.getElementById('password');i.type=i.type==='password'?'text':'password'" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 inline-flex items-center justify-center text-light-on-surface-variant" aria-label="Tampilkan kata sandi">
                <span class="material-symbols-outlined text-[20px]">visibility</span>
            </button>
        </div>
    </div>
    <label class="inline-flex items-center gap-2.5 font-body text-body-md text-light-on-surface-variant">
        <input type="checkbox" name="remember" value="1" class="rounded border-light-outline text-light-primary focus:ring-light-primary"> Ingat saya
    </label>
    <button class="btn btn-primary w-full py-3">Masuk</button>
</form>

<p class="font-body text-body-md text-light-on-surface-variant text-center">
    Belum punya akun? <a href="{{ route('register') }}" class="font-label text-label-lg text-light-primary hover:underline">Daftar gratis</a>
</p>
@endsection
