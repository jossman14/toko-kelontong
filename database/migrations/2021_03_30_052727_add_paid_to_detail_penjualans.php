<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaidToDetailPenjualans extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('detail_penjualans', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_penjualans', 'id_pembeli')) { $table->string('id_pembeli'); }
            if (!Schema::hasColumn('detail_penjualans', 'id_barang')) { $table->string('id_barang'); }
            if (!Schema::hasColumn('detail_penjualans', 'jumlah_barang')) { $table->string('jumlah_barang'); }
            if (!Schema::hasColumn('detail_penjualans', 'jumlah_harga')) { $table->string('jumlah_harga'); }
            if (!Schema::hasColumn('detail_penjualans', 'lunas')) { $table->string('lunas'); }
            if (!Schema::hasColumn('detail_penjualans', 'deleted_at')) { $table->softDeletes(); } 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('detail_penjualans', function (Blueprint $table) {
            //
        });
    }
}
