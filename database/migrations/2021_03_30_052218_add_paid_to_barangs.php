<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaidToBarangs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('barangs', function (Blueprint $table) {
            if (!Schema::hasColumn('barangs', 'nama_barang')) { $table->string("nama_barang"); }
            if (!Schema::hasColumn('barangs', 'harga')) { $table->string("harga"); }
            if (!Schema::hasColumn('barangs', 'diskon')) { $table->string("diskon"); }
            if (!Schema::hasColumn('barangs', 'jumlah_stok')) { $table->string("jumlah_stok"); }
            if (!Schema::hasColumn('barangs', 'kadaluarsa')) { $table->string("kadaluarsa"); }
            if (!Schema::hasColumn('barangs', 'id_supplier')) { $table->string("id_supplier"); }
            if (!Schema::hasColumn('barangs', 'deleted_at')) { $table->softDeletes(); }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('barangs', function (Blueprint $table) {
            //
        });
    }
}
