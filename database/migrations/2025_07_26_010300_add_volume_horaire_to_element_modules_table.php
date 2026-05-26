<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVolumeHoraireToElementModulesTable extends Migration
{
    public function up()
    {
        Schema::table('element_modules', function (Blueprint $table) {
            $table->integer('volume_horaire')->nullable()->after('description'); 
            // after('description') place le champ après "description", ajuste si besoin
        });
    }

    public function down()
    {
        Schema::table('element_modules', function (Blueprint $table) {
            $table->dropColumn('volume_horaire');
        });
    }
}
