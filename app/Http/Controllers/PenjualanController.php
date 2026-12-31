<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPenjualan;
use App\Models\Hutang;
use App\Models\Pembeli;
use App\Models\Penjualan;
use App\Models\Piutang;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenjualanController extends Controller
{
    public function index(): View
    {
        return view('penjualan.index', ['data' => Penjualan::with('pembeli', 'hutang')->latest('id')->paginate(25)]);
    }

    public function create(): View
    {
        return view('penjualan.create', [
            'barang' => Barang::orderBy('nama_barang')->get()->map(fn (Barang $b) => [
                'id' => $b->id, 'nama' => $b->nama_barang, 'harga' => $b->hargaJual(), 'stok' => $b->jumlah_stok,
            ]),
            'pembeli' => Pembeli::orderBy('nama')->pluck('nama', 'id'),
            'kunci' => old('kunci', (string) Str::uuid()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kunci' => 'required|uuid',
            'id_pembeli' => ['nullable', Rule::exists('pembelis', 'id')->withoutTrashed()],
            'bayar' => 'required|integer|min:0|max:'.self::MAKS_RUPIAH * 100,
            'item' => 'required|array|min:1|max:200',
            'item.*.id_barang' => 'required|integer|distinct',
            'item.*.jumlah' => 'required|integer|min:1|max:'.self::MAKS_JUMLAH,
        ]);

        // Tombol yang terklik dua kali mengirim kunci yang sama: tampilkan nota pertama, jangan catat lagi.
        if ($lama = Penjualan::withTrashed()->firstWhere('kunci', $data['kunci'])) {
            return $this->keNota($lama);
        }
        try {
            $penjualan = DB::transaction(fn () => $this->catat($data), 3);
        } catch (UniqueConstraintViolationException) {
            return $this->keNota(Penjualan::withTrashed()->where('kunci', $data['kunci'])->firstOrFail());
        }

        return $this->keNota($penjualan)->with('hasil', 'Transaksi tersimpan.');
    }

    public function show(Penjualan $penjualan): View
    {
        return view('penjualan.show', ['penjualan' => $penjualan->load('pembeli', 'detail.barang', 'hutang')]);
    }

    /** Batalkan nota: stok kembali, utang dan pembayarannya ikut dibatalkan. */
    public function destroy(Penjualan $penjualan): RedirectResponse
    {
        DB::transaction(function () use ($penjualan) {
            $penjualan = Penjualan::lockForUpdate()->findOrFail($penjualan->id);
            foreach ($penjualan->detail()->orderBy('id_barang')->get() as $baris) {
                Barang::withTrashed()->whereKey($baris->id_barang)->increment('jumlah_stok', $baris->jumlah_barang);
            }
            foreach ([DetailPenjualan::class, Hutang::class, Piutang::class] as $model) {
                $model::where('id_penjualan', $penjualan->id)->delete();
            }
            $penjualan->delete();
        });

        return redirect('/penjualan')->with('hasil', "Nota #{$penjualan->id} dibatalkan dan stoknya dikembalikan.");
    }

    private function keNota(Penjualan $penjualan): RedirectResponse
    {
        return $penjualan->trashed()
            ? redirect('/penjualan')->with('gagal', "Nota #{$penjualan->id} sudah dibatalkan.")
            : redirect()->route('penjualan.show', $penjualan);
    }

    /** Harga dan total dihitung dari basis data, bukan dari isian peramban. */
    private function catat(array $data): Penjualan
    {
        $jumlah = array_column($data['item'], 'jumlah', 'id_barang');
        $barang = Barang::whereKey(array_keys($jumlah))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        $baris = [];
        $total = 0;
        foreach ($jumlah as $id => $n) {
            $b = $barang->get($id) ?? throw ValidationException::withMessages(['item' => 'Ada barang yang sudah dihapus. Muat ulang halaman kasir.']);
            if ($n > $b->jumlah_stok) {
                throw ValidationException::withMessages(['item' => "Stok {$b->nama_barang} tinggal {$b->jumlah_stok}."]);
            }
            $harga = $b->hargaJual() * $n;
            $total += $harga;
            $baris[] = ['id_barang' => $id, 'jumlah_barang' => $n, 'jumlah_harga' => $harga];
        }
        $kurang = max(0, $total - $data['bayar']);
        $pembeli = $data['id_pembeli'] ?? null;
        if ($kurang > 0 && ! $pembeli) {
            throw ValidationException::withMessages(['bayar' => 'Uangnya kurang Rp'.number_format($kurang, 0, ',', '.').'. Pilih pembeli untuk mencatatnya sebagai utang.']);
        }

        $penjualan = Penjualan::create(['id_pembeli' => $pembeli, 'jumlah_total' => $total, 'bayar' => $data['bayar'], 'kunci' => $data['kunci']]);
        foreach ($baris as $isi) {
            $penjualan->detail()->create($isi + ['id_pembeli' => $pembeli, 'lunas' => $kurang ? DetailPenjualan::BELUM_LUNAS : DetailPenjualan::LUNAS]);
            $barang[$isi['id_barang']]->decrement('jumlah_stok', $isi['jumlah_barang']);
        }
        if ($kurang > 0) {
            Hutang::create(['id_pembeli' => $pembeli, 'id_penjualan' => $penjualan->id, 'jumlah_kurang' => $kurang]);
        }

        return $penjualan;
    }
}
