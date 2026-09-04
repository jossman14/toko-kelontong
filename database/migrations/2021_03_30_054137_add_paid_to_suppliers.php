<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaidToSuppliers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('suppliers', 'deleted_at')) { $table->softDeletes(); }
            if (!Schema::hasColumn('suppliers', 'nama_supplier')) { $table->string("nama_supplier"); }
            if (!Schema::hasColumn('suppliers', 'alamat')) { $table->string("alamat"); }
            if (!Schema::hasColumn('suppliers', 'no_hp')) { $table->string("no_hp"); }
            if (!Schema::hasColumn('suppliers', 'catatan')) { $table->text("catatan"); }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('suppliers', function (Blueprint $table) {
            //
        });
    }
}
