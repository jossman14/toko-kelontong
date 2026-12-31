@props(['ke', 'tanya', 'teks' => 'Hapus'])
<form method="post" action="{{ $ke }}" data-tanya="{{ $tanya }}">@csrf @method('delete')<button type="submit" class="tautan bahaya">{{ $teks }}</button></form>
