<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaidToPembelis extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pembelis', function (Blueprint $table) {
            if (!Schema::hasColumn('pembelis', 'nama')) { $table->string("nama"); }
            if (!Schema::hasColumn('pembelis', 'alamat')) { $table->string("alamat"); }
            if (!Schema::hasColumn('pembelis', 'no_hp')) { $table->string("no_hp"); }
            if (!Schema::hasColumn('pembelis', 'deleted_at')) { $table->softDeletes(); }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pembelis', function (Blueprint $table) {
            //
        });
    }
}
