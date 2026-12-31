<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Semua kolom angka dulu bertipe VARCHAR dan tidak divalidasi. Migrasi ini mengubahnya ke angka/tanggal.
 *
 * Uang dan jumlah yang tidak bisa dibaca membatalkan migrasi sebelum ada yang diubah. Rujukan dan tanggal
 * yang tidak terbaca (misalnya "Pilih Pembeli" dari formulir lama) dikosongkan dan nilainya ditulis ke log.
 */
return new class extends Migration
{
    private const ANGKA = [
        'barangs' => ['harga', 'diskon', 'jumlah_stok'],
        'gudangs' => ['jumlah_barang'],
        'penjualans' => ['jumlah_total'],
        'detail_penjualans' => ['jumlah_barang', 'jumlah_harga'],
        'hutangs' => ['jumlah_kurang'],
        'piutangs' => ['jumlah_bayar'],
    ];

    private const RUJUKAN = [
        'barangs' => ['id_supplier'],
        'gudangs' => ['id_barang'],
        'penjualans' => ['id_pembeli'],
        'detail_penjualans' => ['id_pembeli', 'id_barang', 'id_penjualan'],
        'hutangs' => ['id_pembeli', 'id_penjualan'],
        'piutangs' => ['id_pembeli', 'id_penjualan'],
    ];

    public function up(): void
    {
        $this->tolakAngkaRusak();

        // Kolom dibuat boleh kosong dulu supaya nilai rusak bisa dikosongkan.
        foreach (self::RUJUKAN as $tabel => $kolom) {
            Schema::table($tabel, function (Blueprint $t) use ($tabel, $kolom) {
                foreach ($kolom as $k) {
                    $t->string($k)->nullable()->change();
                }
                if ($tabel === 'barangs') {
                    $t->string('kadaluarsa')->nullable()->change();
                }
            });
        }

        foreach (self::ANGKA as $tabel => $kolom) {
            foreach (DB::table($tabel)->orderBy('id')->lazy() as $baris) {
                $ubah = [];
                foreach ($kolom as $k) {
                    $ubah[$k] = (string) self::angka($baris->$k);
                }
                foreach (self::RUJUKAN[$tabel] as $k) {
                    $ubah[$k] = ctype_digit(trim((string) $baris->$k)) ? trim($baris->$k) : null;
                }
                if ($tabel === 'barangs') {
                    $ubah['kadaluarsa'] = self::tanggal($baris->kadaluarsa);
                }
                foreach ($ubah as $k => $v) {
                    if ($v === null && filled($baris->$k)) {
                        Log::warning("Migrasi: {$tabel}.{$k} id {$baris->id} dikosongkan, nilai lama: {$baris->$k}");
                    }
                }
                DB::table($tabel)->where('id', $baris->id)->update($ubah);
            }
        }

        foreach (self::ANGKA as $tabel => $kolom) {
            Schema::table($tabel, function (Blueprint $t) use ($tabel, $kolom) {
                foreach ($kolom as $k) {
                    $t->unsignedBigInteger($k)->default(0)->change();
                }
                foreach (self::RUJUKAN[$tabel] as $k) {
                    $t->unsignedBigInteger($k)->nullable()->index()->change();
                }
            });
        }

        Schema::table('barangs', fn (Blueprint $t) => $t->date('kadaluarsa')->nullable()->change());
        Schema::table('penjualans', function (Blueprint $t) {
            $t->unsignedBigInteger('bayar')->nullable();
            $t->uuid('kunci')->nullable()->unique();
            $t->index('created_at');
        });
        Schema::table('piutangs', fn (Blueprint $t) => $t->unsignedBigInteger('id_hutang')->nullable()->index());
        Schema::table('suppliers', fn (Blueprint $t) => $t->text('catatan')->nullable()->change());
        Schema::table('suppliers', fn (Blueprint $t) => $t->string('alamat')->nullable()->change());
        Schema::table('suppliers', fn (Blueprint $t) => $t->string('no_hp')->nullable()->change());
        Schema::table('pembelis', function (Blueprint $t) {
            $t->string('alamat')->nullable()->change();
            $t->string('no_hp')->nullable()->change();
        });
    }

    /** Tipe kolom sengaja tidak dikembalikan ke VARCHAR; angka tetap terbaca oleh kode lama. */
    public function down(): void
    {
        Schema::table('piutangs', fn (Blueprint $t) => $t->dropColumn('id_hutang'));
        Schema::table('penjualans', function (Blueprint $t) {
            $t->dropIndex(['created_at']);
            $t->dropUnique(['kunci']);
            $t->dropColumn(['bayar', 'kunci']);
        });
        foreach (self::RUJUKAN as $tabel => $kolom) {
            Schema::table($tabel, function (Blueprint $t) use ($kolom) {
                foreach ($kolom as $k) {
                    $t->dropIndex([$k]);
                }
            });
        }
    }

    private function tolakAngkaRusak(): void
    {
        $rusak = [];
        foreach (self::ANGKA as $tabel => $kolom) {
            foreach (DB::table($tabel)->orderBy('id')->lazy() as $baris) {
                foreach ($kolom as $k) {
                    if (self::angka($baris->$k) === null) {
                        $rusak[] = "{$tabel}.{$k} id {$baris->id}: \"{$baris->$k}\"";
                    }
                }
            }
        }
        if ($rusak) {
            throw new RuntimeException("Migrasi dibatalkan, belum ada data yang diubah. Perbaiki angka berikut lalu ulangi:\n".implode("\n", $rusak));
        }
    }

    /** "12500", "Rp 12.500", "12.500,00" -> 12500. Kosong -> 0. Selain itu null. */
    private static function angka(?string $teks): ?int
    {
        $teks = preg_replace('/^rp\.?\s*|\s+/i', '', trim((string) $teks));
        if ($teks === '') {
            return 0;
        }
        if (! preg_match('/^(\d{1,15}|\d{1,3}(?:\.\d{3}){1,4})(?:,0+|,-)?$/', $teks, $cocok)) {
            return null;
        }

        return (int) str_replace('.', '', $cocok[1]);
    }

    private static function tanggal(?string $teks): ?string
    {
        foreach (['Y-m-d', 'd-m-Y', 'd/m/Y'] as $format) {
            $tanggal = DateTimeImmutable::createFromFormat('!'.$format, trim((string) $teks));
            if ($tanggal && $tanggal->format($format) === trim((string) $teks)) {
                return $tanggal->format('Y-m-d');
            }
        }

        return null;
    }
};
