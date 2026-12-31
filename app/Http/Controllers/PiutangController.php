<?php

namespace App\Http\Controllers;

use App\Models\Hutang;
use App\Models\Piutang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PiutangController extends Controller
{
    public function index(): View
    {
        return view('piutang.index', ['data' => Piutang::with('pembeli')->latest('id')->paginate(25)]);
    }

    public function create(Request $request): View
    {
        return view('piutang.form', [
            'pilih' => $request->integer('hutang'),
            'hutang' => Hutang::with('pembeli')->where('jumlah_kurang', '>', 0)->latest('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['id_hutang' => 'required|integer', 'jumlah_bayar' => 'required|integer|min:1|max:'.self::MAKS_RUPIAH * 100]);
        $sisa = DB::transaction(function () use ($data) {
            $hutang = Hutang::lockForUpdate()->find($data['id_hutang'])
                ?? throw ValidationException::withMessages(['id_hutang' => 'Utang tidak ditemukan.']);
            if ($data['jumlah_bayar'] > $hutang->jumlah_kurang) {
                throw ValidationException::withMessages(['jumlah_bayar' => 'Sisa utangnya hanya Rp'.number_format($hutang->jumlah_kurang, 0, ',', '.').'.']);
            }
            $hutang->pembayaran()->create([
                'id_pembeli' => $hutang->id_pembeli, 'id_penjualan' => $hutang->id_penjualan, 'jumlah_bayar' => $data['jumlah_bayar'],
            ]);
            $hutang->setSisa($hutang->jumlah_kurang - $data['jumlah_bayar']);

            return $hutang->jumlah_kurang;
        });

        return redirect('/hutang')->with('hasil', $sisa ? 'Pembayaran dicatat, sisa Rp'.number_format($sisa, 0, ',', '.').'.' : 'Pembayaran dicatat, utangnya lunas.');
    }

    /** Batalkan pembayaran: jumlahnya kembali menjadi utang. */
    public function destroy(Piutang $piutang): RedirectResponse
    {
        if (! $piutang->id_hutang) {
            return back()->with('gagal', 'Pembayaran dari versi lama tidak terhubung ke catatan utang, jadi tidak bisa dibatalkan otomatis.');
        }
        DB::transaction(function () use ($piutang) {
            $hutang = Hutang::lockForUpdate()->findOrFail($piutang->id_hutang);
            // Kunci di utang membuat pembatalan ganda menunggu; yang kedua mendapat 404.
            $bayar = Piutang::lockForUpdate()->findOrFail($piutang->id);
            $bayar->delete();
            $hutang->setSisa($hutang->jumlah_kurang + $bayar->jumlah_bayar);
        });

        return redirect('/piutang')->with('hasil', 'Pembayaran dibatalkan dan utangnya dikembalikan.');
    }
}
