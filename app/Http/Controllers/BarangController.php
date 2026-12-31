<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $cari = is_string($q) ? mb_substr(trim($q), 0, 100) : '';
        $data = Barang::with('supplier')->when($cari !== '', fn ($q) => $q->whereLike('nama_barang', '%'.addcslashes($cari, '%_\\').'%'))
            ->orderBy('nama_barang')->paginate(25)->withQueryString();

        return view('barang.index', compact('data', 'cari'));
    }

    public function create(): View
    {
        return $this->form(new Barang(['diskon' => 0, 'jumlah_stok' => 0]));
    }

    public function store(Request $request): RedirectResponse
    {
        Barang::create($this->data($request));

        return redirect('/barang')->with('hasil', 'Barang ditambahkan.');
    }

    public function edit(Barang $barang): View
    {
        return $this->form($barang);
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $barang->update($this->data($request));

        return redirect('/barang')->with('hasil', 'Barang disimpan.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if (Gudang::where('id_barang', $barang->id)->where('jumlah_barang', '>', 0)->exists()) {
            return back()->with('gagal', "{$barang->nama_barang} masih punya stok di gudang. Pindahkan atau hapus stoknya dulu.");
        }
        $barang->delete();

        return redirect('/barang')->with('hasil', "{$barang->nama_barang} dihapus. Nota lama tetap tersimpan.");
    }

    private function form(Barang $barang): View
    {
        return view('barang.form', ['barang' => $barang, 'supplier' => Supplier::orderBy('nama_supplier')->pluck('nama_supplier', 'id')]);
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|integer|min:0|max:'.self::MAKS_RUPIAH,
            'diskon' => 'required|integer|min:0|lte:harga',
            'jumlah_stok' => 'required|integer|min:0|max:'.self::MAKS_JUMLAH,
            'kadaluarsa' => 'nullable|date_format:Y-m-d',
            'id_supplier' => ['nullable', Rule::exists('suppliers', 'id')->withoutTrashed()],
        ]);
    }
}
