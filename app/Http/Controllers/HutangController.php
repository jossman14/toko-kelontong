<?php

namespace App\Http\Controllers;

use App\Models\Hutang;
use App\Models\Pembeli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HutangController extends Controller
{
    public function index(): View
    {
        return view('hutang.index', [
            'data' => Hutang::with('pembeli')->orderByRaw('jumlah_kurang = 0')->latest('id')->paginate(25),
            'total' => Hutang::sum('jumlah_kurang'),
        ]);
    }

    /** Untuk utang lama yang tidak punya nota. Utang dari kasir tercatat sendiri. */
    public function create(): View
    {
        return view('hutang.form', ['pembeli' => Pembeli::orderBy('nama')->pluck('nama', 'id')]);
    }

    public function store(Request $request): RedirectResponse
    {
        Hutang::create($request->validate([
            'id_pembeli' => ['required', Rule::exists('pembelis', 'id')->withoutTrashed()],
            'jumlah_kurang' => 'required|integer|min:1|max:'.self::MAKS_RUPIAH,
        ]));

        return redirect('/hutang')->with('hasil', 'Utang dicatat.');
    }

    public function destroy(Hutang $hutang): RedirectResponse
    {
        if ($hutang->id_penjualan || $hutang->pembayaran()->exists()) {
            return back()->with('gagal', 'Utang yang berasal dari nota atau sudah dicicil tidak bisa dihapus. Batalkan notanya atau pembayarannya.');
        }
        $hutang->delete();

        return redirect('/hutang')->with('hasil', 'Catatan utang dihapus.');
    }
}
