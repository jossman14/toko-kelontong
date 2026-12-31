@props(['nama', 'label', 'nilai' => null, 'tipe' => 'text', 'pilihan' => null, 'kosong' => 'Pilih dulu', 'bantuan' => null])
<div class="isian">
    <label for="{{ $nama }}">{{ $label }}@unless ($attributes->has('required')) <span>(boleh kosong)</span>@endunless</label>
    @php($deskripsi = trim(($bantuan ? "$nama-bantuan " : '').($errors->has($nama) ? "$nama-galat" : '')))
    @php($atribut = $attributes->merge(['id' => $nama, 'name' => $nama, 'aria-describedby' => $deskripsi ?: null, 'aria-invalid' => $errors->has($nama) ? 'true' : null]))
    @if ($pilihan !== null)
        <select {{ $atribut }}>
            <option value="">{{ $kosong }}</option>
            @foreach ($pilihan as $id => $teks)<option value="{{ $id }}" @selected((string) old($nama, $nilai) === (string) $id)>{{ $teks }}</option>@endforeach
        </select>
    @elseif ($tipe === 'textarea')
        <textarea rows="3" {{ $atribut }}>{{ old($nama, $nilai) }}</textarea>
    @else
        <input type="{{ $tipe }}" value="{{ $tipe === 'password' ? '' : old($nama, $nilai) }}" @if ($tipe === 'number') inputmode="numeric" step="1" min="0" @endif {{ $atribut }}>
    @endif
    @if ($bantuan)<p class="bantuan" id="{{ $nama }}-bantuan">{{ $bantuan }}</p>@endif
    @error($nama)<p class="galat" id="{{ $nama }}-galat">{{ $message }}</p>@enderror
</div>
