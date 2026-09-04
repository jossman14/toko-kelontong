<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaidToPiutangs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('piutangs', function (Blueprint $table) {
            if (!Schema::hasColumn('piutangs', 'id_pembeli')) { $table->string("id_pembeli"); }
            if (!Schema::hasColumn('piutangs', 'id_penjualan')) { $table->string("id_penjualan"); }
            if (!Schema::hasColumn('piutangs', 'jumlah_bayar')) { $table->string("jumlah_bayar"); }
            if (!Schema::hasColumn('piutangs', 'deleted_at')) { $table->softDeletes(); }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('piutangs', function (Blueprint $table) {
            //
        });
    }
}
