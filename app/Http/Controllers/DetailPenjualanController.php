<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use Illuminate\View\View;

class DetailPenjualanController extends Controller
{
    public function __invoke(): View
    {
        return view('detail-penjualan', ['data' => DetailPenjualan::with('barang', 'pembeli')->latest('id')->paginate(25)]);
    }
}
