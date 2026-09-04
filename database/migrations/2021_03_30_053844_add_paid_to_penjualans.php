<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaidToPenjualans extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('penjualans', function (Blueprint $table) {
            if (!Schema::hasColumn('penjualans', 'id_pembeli')) { $table->string('id_pembeli'); }
            if (!Schema::hasColumn('penjualans', 'jumlah_total')) { $table->string('jumlah_total'); }
            if (!Schema::hasColumn('penjualans', 'deleted_at')) { $table->softDeletes(); }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('penjualans', function (Blueprint $table) {
            //
        });
    }
}
