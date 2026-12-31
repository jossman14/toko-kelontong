<x-layout judul="Masuk">
    <form method="post" action="{{ url('masuk') }}" class="kertas masuk">
        @csrf
        <img src="{{ asset('favicon.svg') }}" alt="" width="56" height="56">
        <h1>{{ config('app.name') }}</h1>
        <x-isian nama="email" label="Email" tipe="email" required autocomplete="username" autofocus />
        <x-isian nama="password" label="Kata sandi" tipe="password" required autocomplete="current-password" />
        <button type="submit" class="tombol">Masuk</button>
    </form>
</x-layout>
