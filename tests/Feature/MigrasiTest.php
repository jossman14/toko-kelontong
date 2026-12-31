<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

/** Data dari versi lama (semua kolom VARCHAR) harus selamat saat naik versi. */
class MigrasiTest extends TestCase
{
    use DatabaseMigrations;

    private const JALUR = 'database/migrations/2026_12_31_000001_rapikan_kolom_toko.php';

    private function keSkemaLama(): void
    {
        $this->artisan('migrate:fresh', ['--path' => array_map(fn ($f) => 'database/migrations/'.basename($f),
            array_filter(glob(database_path('migrations/*.php')), fn ($f) => ! str_contains($f, '2026_')))])->assertSuccessful();
    }

    private function barangLama(array $isi): int
    {
        return DB::table('barangs')->insertGetId($isi + ['nama_barang' => 'Gula', 'harga' => '18000', 'diskon' => '0', 'jumlah_stok' => '5', 'kadaluarsa' => '', 'id_supplier' => '1']);
    }

    public function test_data_lama_diubah_tanpa_hilang(): void
    {
        $this->keSkemaLama();
        $a = $this->barangLama(['harga' => 'Rp 12.500', 'kadaluarsa' => '31/01/2027', 'id_supplier' => 'Pilih Supplier']);
        $b = $this->barangLama(['harga' => '12.500,00', 'diskon' => '', 'kadaluarsa' => '3']);
        DB::table('penjualans')->insert(['id_pembeli' => 'Pilih Pembeli', 'jumlah_total' => '25000']);
        $this->artisan('migrate')->assertSuccessful();

        $a = DB::table('barangs')->find($a);
        $this->assertSame([12500, '2027-01-31', null], [$a->harga, $a->kadaluarsa, $a->id_supplier]);
        $b = DB::table('barangs')->find($b);
        $this->assertSame([12500, 0, null, 1], [$b->harga, $b->diskon, $b->kadaluarsa, $b->id_supplier]);
        $this->assertSame([null, 25000], [DB::table('penjualans')->value('id_pembeli'), DB::table('penjualans')->value('jumlah_total')]);

        $this->artisan('migrate:rollback', ['--path' => self::JALUR])->assertSuccessful();
        $this->assertFalse(Schema::hasColumn('penjualans', 'kunci'));
        $this->artisan('migrate')->assertSuccessful();
    }

    public function test_angka_rusak_membatalkan_sebelum_ada_yang_berubah(): void
    {
        $this->keSkemaLama();
        $this->barangLama(['harga' => 'Rp 1.000']);
        $this->barangLama(['jumlah_stok' => 'sepuluh']);
        try {
            $this->artisan('migrate')->run();
            $this->fail('Migrasi seharusnya batal');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('barangs.jumlah_stok id 2: "sepuluh"', $e->getMessage());
        }
        $this->assertSame('Rp 1.000', DB::table('barangs')->value('harga'));
        $this->assertSame('varchar', Schema::getColumnType('barangs', 'harga'));
    }
}
