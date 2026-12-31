<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Hutang;
use App\Models\Penjualan;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        $hariIni = Penjualan::where('created_at', '>=', today());

        return view('beranda', [
            'omzetHari' => (clone $hariIni)->sum('jumlah_total'),
            'notaHari' => (clone $hariIni)->count(),
            'omzetBulan' => Penjualan::where('created_at', '>=', today()->startOfMonth())->sum('jumlah_total'),
            'utang' => Hutang::sum('jumlah_kurang'),
            'penghutang' => Hutang::where('jumlah_kurang', '>', 0)->distinct()->count('id_pembeli'),
            'adaBarang' => Barang::exists(),
            'tipis' => Barang::where('jumlah_stok', '<=', Barang::STOK_TIPIS)->orderBy('jumlah_stok')->orderBy('nama_barang')->limit(8)->get(),
            'kadaluarsa' => Barang::where('jumlah_stok', '>', 0)->where('kadaluarsa', '<=', today()->addDays(30))->orderBy('kadaluarsa')->limit(8)->get(),
            'terbaru' => Penjualan::with('pembeli')->latest('id')->limit(6)->get(),
        ]);
    }
}
