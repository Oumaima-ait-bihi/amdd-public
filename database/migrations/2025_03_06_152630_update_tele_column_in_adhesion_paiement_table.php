<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('adhesion_paiement', function (Blueprint $table) {
            $table->string('tele', 20)->change();  // Change 'tele' to string with length 20
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('adhesion_paiement', function (Blueprint $table) {
            $table->integer('tele')->change();  // Revert back to INT if necessary
        });
    }
};
