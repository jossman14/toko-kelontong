@props(['judul', 'model' => null, 'jalur', 'tombol' => 'Simpan'])
<x-layout :$judul>
    <h1>{{ $judul }}</h1>
    <form method="post" action="{{ $model?->exists ? url("$jalur/{$model->id}") : url($jalur) }}" class="kertas sempit">
        @csrf
        @if ($model?->exists) @method('put') @endif
        {{ $slot }}
        <div class="aksi"><button type="submit" class="tombol">{{ $tombol }}</button><a href="{{ url($jalur) }}">Batal</a></div>
    </form>
</x-layout>
