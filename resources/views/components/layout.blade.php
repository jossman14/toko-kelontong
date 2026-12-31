@props(['judul'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} | {{ config('app.name') }}</title>
    <meta name="theme-color" content="#1d2c66">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</head>
<body>
<a class="lewati" href="#isi">Langsung ke isi</a>
@auth
<header class="sisi">
    <a href="{{ url('/') }}" class="merek"><img src="{{ asset('favicon.svg') }}" alt="" width="36" height="36">{{ config('app.name') }}</a>
    <button type="button" class="buka-menu" id="buka-menu" aria-expanded="false" aria-controls="menu" hidden>Menu</button>
    <nav id="menu" class="menu" aria-label="Utama">
        @foreach ([
            ['penjualan/create', 'Kasir'], ['/', 'Ringkasan'],
            ['penjualan', 'Nota penjualan'], ['detail-penjualan', 'Barang terjual'], ['hutang', 'Utang pembeli'], ['piutang', 'Pembayaran utang'],
            ['barang', 'Barang'], ['gudang', 'Gudang'], ['supplier', 'Supplier'], ['pembeli', 'Pembeli'],
        ] as [$jalur, $nama])
            <a href="{{ url($jalur) }}" @if (request()->is($jalur) || ($jalur !== 'penjualan/create' && ! request()->is('penjualan/create') && request()->is("$jalur/*"))) aria-current="page" @endif>{{ $nama }}</a>
        @endforeach
        <form method="post" action="{{ route('keluar') }}">@csrf<button type="submit">Keluar</button></form>
    </nav>
</header>
@endauth
<main id="isi" tabindex="-1">
    @if (session('hasil'))<p class="pesan" role="status">{{ session('hasil') }}</p>@endif
    @if (session('gagal'))<p class="pesan salah" role="alert">{{ session('gagal') }}</p>@endif
    {{ $slot }}
</main>
</body>
</html>
