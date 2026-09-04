<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaidToHutangs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hutangs', function (Blueprint $table) {
            if (!Schema::hasColumn('hutangs', 'id_pembeli')) { $table->string("id_pembeli"); }
            if (!Schema::hasColumn('hutangs', 'id_penjualan')) { $table->string("id_penjualan"); }
            if (!Schema::hasColumn('hutangs', 'jumlah_kurang')) { $table->string("jumlah_kurang"); }
            if (!Schema::hasColumn('hutangs', 'deleted_at')) { $table->softDeletes(); }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hutangs', function (Blueprint $table) {
            //
        });
    }
}
