<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTeleColumnInAdhesionPreinscriptionTable extends Migration
{
    public function up()
    {
        Schema::table('adhesion_preinscription', function (Blueprint $table) {
            $table->string('tele', 20)->change();  // Change 'tele' to string with length 20
        });
    }

    public function down()
    {
        Schema::table('adhesion_preinscription', function (Blueprint $table) {
            $table->integer('tele')->change();  // Revert back to INT if necessary
        });
    }
}
