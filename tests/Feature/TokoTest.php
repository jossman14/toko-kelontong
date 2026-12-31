<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\DetailPenjualan;
use App\Models\Gudang;
use App\Models\Hutang;
use App\Models\Pembeli;
use App\Models\Penjualan;
use App\Models\Piutang;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TokoTest extends TestCase
{
    use RefreshDatabase;

    private function masuk(): self
    {
        return $this->actingAs(User::create(['name' => 'Kasir', 'email' => 'kasir@example.com', 'password' => 'sandi-panjang-sekali']));
    }

    private function barang(array $isi = []): Barang
    {
        return Barang::create($isi + ['nama_barang' => 'Gula 1 kg', 'harga' => 18000, 'diskon' => 500, 'jumlah_stok' => 10]);
    }

    private function jual(array $item, int $bayar, ?Pembeli $pembeli = null, ?string $kunci = null)
    {
        return $this->post('/penjualan', [
            'kunci' => $kunci ?? (string) Str::uuid(), 'bayar' => $bayar, 'id_pembeli' => $pembeli?->id,
            'item' => array_map(fn ($i) => ['id_barang' => $i[0]->id, 'jumlah' => $i[1]], $item),
        ]);
    }

    public static function halaman(): array
    {
        return array_map(fn ($h) => [$h], [
            '/', '/barang', '/barang/create', '/supplier', '/supplier/create', '/pembeli', '/pembeli/create', '/gudang', '/gudang/create',
            '/penjualan', '/penjualan/create', '/detail-penjualan', '/hutang', '/hutang/create', '/piutang', '/piutang/create',
        ]);
    }

    #[DataProvider('halaman')]
    public function test_semua_halaman_butuh_login(string $jalur): void
    {
        $this->get($jalur)->assertRedirect('/masuk');
    }

    #[DataProvider('halaman')]
    public function test_halaman_terbuka_saat_kosong_dan_berisi(string $jalur): void
    {
        $this->masuk()->get($jalur)->assertOk();
        $p = Pembeli::create(['nama' => 'Bu Sri']);
        $s = Supplier::create(['nama_supplier' => 'CV Manis']);
        $b = $this->barang(['id_supplier' => $s->id, 'kadaluarsa' => today()->addDays(3)]);
        Gudang::create(['id_barang' => $b->id, 'jumlah_barang' => 4]);
        $this->jual([[$b, 2]], 0, $p)->assertSessionHasNoErrors();
        $this->post('/piutang', ['id_hutang' => Hutang::first()->id, 'jumlah_bayar' => 1000])->assertSessionHasNoErrors();
        $this->get($jalur)->assertOk()->assertDontSee('<<<<<<<', false);
        // Dulu menghapus pembeli, barang, atau supplier membuat daftar lain galat 500.
        $p->delete();
        $s->delete();
        $b->delete();
        $this->get($jalur)->assertOk();
    }

    public function test_perubahan_data_tanpa_login_ditolak(): void
    {
        $b = $this->barang();
        $this->delete("/barang/{$b->id}")->assertRedirect('/masuk');
        $this->post('/supplier', ['nama_supplier' => 'X'])->assertRedirect('/masuk');
        $this->assertNotSoftDeleted($b);
        $this->assertDatabaseCount('suppliers', 0);
    }

    public function test_login_salah_dibatasi_dan_login_benar_berhasil(): void
    {
        User::create(['name' => 'Kasir', 'email' => 'kasir@example.com', 'password' => 'sandi-panjang-sekali']);
        $benar = ['email' => 'kasir@example.com', 'password' => 'sandi-panjang-sekali'];
        $this->post('/masuk', $benar)->assertRedirect('/');
        $this->assertAuthenticated();
        $this->post('/keluar')->assertRedirect('/masuk');
        $this->assertGuest();
        foreach (range(1, 5) as $_) {
            $this->post('/masuk', ['password' => 'salah'] + $benar)->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
        }
        $this->post('/masuk', $benar)->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_perintah_buat_pengguna(): void
    {
        $this->artisan('toko:pengguna a@example.com')->expectsQuestion('Kata sandi (minimal 10 karakter)', 'pendek')->assertFailed();
        $this->artisan('toko:pengguna a@example.com')->expectsQuestion('Kata sandi (minimal 10 karakter)', 'cukup-panjang')->assertSuccessful();
        $this->post('/masuk', ['email' => 'a@example.com', 'password' => 'cukup-panjang'])->assertRedirect('/');
    }

    public function test_header_keamanan(): void
    {
        $this->get('/masuk')->assertHeader('X-Frame-Options', 'DENY')->assertHeader('Content-Security-Policy');
        $this->masuk()->get('/')->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_penjualan_menghitung_total_dan_mengurangi_stok(): void
    {
        $this->masuk();
        $a = $this->barang();
        $b = $this->barang(['nama_barang' => 'Kopi', 'harga' => 2000, 'diskon' => 0]);
        $this->jual([[$a, 2], [$b, 3]], 50000)->assertRedirect('/penjualan/'.Penjualan::first()->id);
        $this->assertSame(41000, Penjualan::first()->jumlah_total);
        $this->assertSame([8, 7], [$a->fresh()->jumlah_stok, $b->fresh()->jumlah_stok]);
        $this->assertDatabaseCount('hutangs', 0);
        $this->get('/penjualan/'.Penjualan::first()->id)->assertSee('Rp41.000')->assertSee('Rp9.000');
        $this->get('/')->assertSee('Rp41.000');
    }

    public function test_harga_dari_peramban_diabaikan(): void
    {
        $b = $this->barang();
        $this->masuk()->post('/penjualan', ['kunci' => (string) Str::uuid(), 'bayar' => 17500, 'jumlah_total' => 1,
            'item' => [['id_barang' => $b->id, 'jumlah' => 1, 'jumlah_harga' => 1, 'harga' => 1]]])->assertSessionHasNoErrors();
        $this->assertSame(17500, Penjualan::first()->jumlah_total);
    }

    public function test_stok_kurang_membatalkan_seluruh_nota(): void
    {
        $this->masuk();
        $a = $this->barang();
        $b = $this->barang(['jumlah_stok' => 1]);
        $this->jual([[$a, 2], [$b, 2]], 999999)->assertSessionHasErrors('item');
        $this->assertDatabaseCount('penjualans', 0);
        $this->assertSame(10, $a->fresh()->jumlah_stok);
    }

    public function test_kiriman_ganda_hanya_dicatat_sekali(): void
    {
        $this->masuk();
        $b = $this->barang();
        $kunci = (string) Str::uuid();
        $this->jual([[$b, 1]], 20000, null, $kunci);
        $this->jual([[$b, 1]], 20000, null, $kunci)->assertRedirect('/penjualan/'.Penjualan::first()->id);
        $this->assertDatabaseCount('penjualans', 1);
        $this->assertSame(9, $b->fresh()->jumlah_stok);
    }

    public static function notaRusak(): array
    {
        return [
            'kosong' => [[]],
            'jumlah nol' => [[['id_barang' => 'B', 'jumlah' => 0]]],
            'jumlah negatif' => [[['id_barang' => 'B', 'jumlah' => -3]]],
            'pecahan' => [[['id_barang' => 'B', 'jumlah' => 1.5]]],
            'barang ganda' => [[['id_barang' => 'B', 'jumlah' => 1], ['id_barang' => 'B', 'jumlah' => 1]]],
            'barang tidak ada' => [[['id_barang' => 999999, 'jumlah' => 1]]],
        ];
    }

    #[DataProvider('notaRusak')]
    public function test_nota_rusak_ditolak(array $item): void
    {
        $b = $this->barang();
        $item = array_map(fn ($i) => ['id_barang' => $i['id_barang'] === 'B' ? $b->id : $i['id_barang']] + $i, $item);
        $this->masuk()->post('/penjualan', ['kunci' => (string) Str::uuid(), 'bayar' => 1000000, 'item' => $item])->assertSessionHasErrors();
        $this->assertDatabaseCount('penjualans', 0);
        $this->assertSame(10, $b->fresh()->jumlah_stok);
        $this->get('/penjualan/create')->assertOk();
    }

    public function test_uang_kurang_menjadi_utang_dan_bisa_dicicil_sampai_lunas(): void
    {
        $this->masuk();
        $b = $this->barang();
        $this->jual([[$b, 2]], 5000)->assertSessionHasErrors('bayar');
        $p = Pembeli::create(['nama' => 'Bu Sri']);
        $this->jual([[$b, 2]], 5000, $p)->assertSessionHasNoErrors();
        $h = Hutang::sole();
        $this->assertSame(30000, $h->jumlah_kurang);
        $this->assertSame(DetailPenjualan::BELUM_LUNAS, DetailPenjualan::sole()->lunas);

        $this->post('/piutang', ['id_hutang' => $h->id, 'jumlah_bayar' => 30001])->assertSessionHasErrors('jumlah_bayar');
        $this->post('/piutang', ['id_hutang' => $h->id, 'jumlah_bayar' => 10000]);
        $this->post('/piutang', ['id_hutang' => $h->id, 'jumlah_bayar' => 20000]);
        $this->assertSame(0, $h->fresh()->jumlah_kurang);
        $this->assertSame(DetailPenjualan::LUNAS, DetailPenjualan::sole()->lunas);

        $bayar = Piutang::latest('id')->first();
        $this->delete("/piutang/{$bayar->id}");
        $this->delete("/piutang/{$bayar->id}")->assertNotFound();
        $this->assertSame(20000, $h->fresh()->jumlah_kurang);
        $this->assertSame(DetailPenjualan::BELUM_LUNAS, DetailPenjualan::sole()->lunas);
    }

    public function test_batal_nota_mengembalikan_stok_dan_utang(): void
    {
        $this->masuk();
        $b = $this->barang();
        $this->jual([[$b, 4]], 0, Pembeli::create(['nama' => 'Bu Sri']));
        $n = Penjualan::sole();
        $b->delete();
        $this->delete("/penjualan/{$n->id}")->assertRedirect('/penjualan');
        $this->delete("/penjualan/{$n->id}")->assertNotFound();
        $this->assertSame(10, Barang::withTrashed()->find($b->id)->jumlah_stok);
        $this->assertSame([0, 0], [Hutang::count(), DetailPenjualan::count()]);
    }

    public function test_barang_divalidasi_dan_nol_tersimpan(): void
    {
        $this->masuk();
        $benar = ['nama_barang' => 'Teh', 'harga' => 5000, 'diskon' => 100, 'jumlah_stok' => 3, 'kadaluarsa' => '', 'id_supplier' => ''];
        $this->post('/barang', $benar)->assertSessionHasNoErrors();
        foreach (['harga' => '5.000', 'diskon' => 5001, 'jumlah_stok' => -1, 'kadaluarsa' => 'besok', 'id_supplier' => 'Pilih Supplier', 'nama_barang' => ''] as $k => $v) {
            $this->post('/barang', [$k => $v] + $benar)->assertSessionHasErrors($k);
        }
        // Dulu nilai 0 dianggap kosong sehingga stok dan potongan tidak bisa diubah menjadi 0.
        $b = Barang::sole();
        $this->put("/barang/{$b->id}", ['diskon' => 0, 'jumlah_stok' => 0] + $benar)->assertSessionHasNoErrors();
        $this->assertSame([0, 0], [$b->fresh()->diskon, $b->fresh()->jumlah_stok]);
    }

    public function test_cari_barang_tidak_menganggap_persen_sebagai_wildcard(): void
    {
        $this->barang(['nama_barang' => 'Susu 100%']);
        $this->barang(['nama_barang' => '<script>x</script>']);
        $this->masuk()->get('/barang?q=%25')->assertSee('Susu 100%')->assertDontSee('script&gt;x', false);
        $this->get('/barang')->assertDontSee('<script>x', false);
        $this->get('/penjualan/create')->assertDontSee('<script>x', false);
        $this->get('/barang?q[]=a')->assertOk();
    }

    public function test_pindah_dari_gudang_ke_toko(): void
    {
        $this->masuk();
        $b = $this->barang();
        $g = Gudang::create(['id_barang' => $b->id, 'jumlah_barang' => 5]);
        $this->delete("/barang/{$b->id}")->assertSessionHas('gagal');
        $this->post("/gudang/{$g->id}/pindah", ['jumlah' => 6])->assertSessionHasErrors('jumlah');
        $this->post("/gudang/{$g->id}/pindah", ['jumlah' => 5])->assertSessionHasNoErrors();
        $this->assertSame([0, 15], [$g->fresh()->jumlah_barang, $b->fresh()->jumlah_stok]);
    }

    public function test_pembeli_berutang_dan_utang_bernota_tidak_bisa_dihapus(): void
    {
        $this->masuk();
        $p = Pembeli::create(['nama' => 'Bu Sri']);
        $this->jual([[$this->barang(), 1]], 0, $p);
        $this->delete("/pembeli/{$p->id}")->assertSessionHas('gagal');
        $this->delete('/hutang/'.Hutang::sole()->id)->assertSessionHas('gagal');
        $this->assertNotSoftDeleted($p);
        $this->post('/hutang', ['id_pembeli' => $p->id, 'jumlah_kurang' => 7000])->assertSessionHasNoErrors();
        $this->delete('/hutang/'.Hutang::latest('id')->first()->id)->assertSessionHas('hasil');
    }
}
