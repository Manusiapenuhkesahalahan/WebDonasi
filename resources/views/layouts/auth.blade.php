<!doctype html>
<html lang="id">
<head>
    <title>@yield('title') — Yayasan Berbagi</title>
    @include('layouts._tema')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
<div class="min-h-screen grid lg:grid-cols-2">
    <aside class="hidden lg:flex flex-col justify-between bg-light-primary text-light-on-primary p-12">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3">
            <span class="w-11 h-11 rounded bg-light-on-primary text-light-primary flex items-center justify-center">
                <span class="material-symbols-outlined icon-fill text-[24px]">volunteer_activism</span>
            </span>
            <span class="font-headline text-title-lg">Yayasan Berbagi</span>
        </a>
        <div class="flex flex-col gap-4 max-w-md">
            <h2 class="font-headline text-display-lg text-balance">Berbagi kebaikan, terpantau secara transparan.</h2>
            <p class="font-body text-body-lg opacity-95">Lihat sendiri berapa dana yang terkumpul, ke siapa disalurkan, dan berapa sisanya. Semua tercatat jelas, lengkap dengan bukti.</p>
        </div>
        <span class="font-body text-body-sm opacity-80">&copy; {{ date('Y') }} Yayasan Berbagi</span>
    </aside>

    <main class="flex items-center justify-center px-5 py-10 sm:px-10">
        <div class="w-full max-w-md flex flex-col gap-6">
            <a href="{{ route('beranda') }}" class="lg:hidden flex items-center gap-3">
                <span class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center">
                    <span class="material-symbols-outlined icon-fill text-[22px]">volunteer_activism</span>
                </span>
                <span class="font-headline text-title-lg">Yayasan Berbagi</span>
            </a>

            @if($errors->any())
                <div class="flex items-start gap-3 px-4 py-3 rounded-md bg-light-error-container text-light-on-error-container">
                    <span class="material-symbols-outlined icon-fill text-[20px]">error</span>
                    <ul class="font-body text-body-md list-disc pl-4">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
