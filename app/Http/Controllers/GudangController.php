<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gudang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GudangController extends Controller
{
    public function index(): View
    {
        return view('gudang.index', ['data' => Gudang::with('barang')->latest('id')->paginate(25)]);
    }

    public function create(): View
    {
        return $this->form(new Gudang);
    }

    public function store(Request $request): RedirectResponse
    {
        Gudang::create($this->data($request));

        return redirect('/gudang')->with('hasil', 'Stok gudang ditambahkan.');
    }

    public function edit(Gudang $gudang): View
    {
        return $this->form($gudang);
    }

    public function update(Request $request, Gudang $gudang): RedirectResponse
    {
        $gudang->update($this->data($request));

        return redirect('/gudang')->with('hasil', 'Stok gudang disimpan.');
    }

    public function destroy(Gudang $gudang): RedirectResponse
    {
        $gudang->delete();

        return redirect('/gudang')->with('hasil', 'Catatan stok gudang dihapus.');
    }

    /** Pindahkan sebagian stok gudang ke rak toko. */
    public function pindah(Request $request, Gudang $gudang): RedirectResponse
    {
        $jumlah = (int) $request->validate(['jumlah' => 'required|integer|min:1|max:'.self::MAKS_JUMLAH])['jumlah'];
        DB::transaction(function () use ($gudang, $jumlah) {
            $gudang = Gudang::lockForUpdate()->findOrFail($gudang->id);
            $barang = Barang::lockForUpdate()->find($gudang->id_barang);
            if (! $barang) {
                throw ValidationException::withMessages(['jumlah' => 'Barang ini sudah dihapus.']);
            }
            if ($jumlah > $gudang->jumlah_barang) {
                throw ValidationException::withMessages(['jumlah' => "Stok gudang {$barang->nama_barang} hanya {$gudang->jumlah_barang}."]);
            }
            $gudang->decrement('jumlah_barang', $jumlah);
            $barang->increment('jumlah_stok', $jumlah);
        });

        return redirect('/gudang')->with('hasil', "{$jumlah} barang dipindahkan ke toko.");
    }

    private function form(Gudang $gudang): View
    {
        return view('gudang.form', ['gudang' => $gudang, 'barang' => Barang::orderBy('nama_barang')->pluck('nama_barang', 'id')]);
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'id_barang' => ['required', Rule::exists('barangs', 'id')->withoutTrashed()],
            'jumlah_barang' => 'required|integer|min:0|max:'.self::MAKS_JUMLAH,
        ]);
    }
}
