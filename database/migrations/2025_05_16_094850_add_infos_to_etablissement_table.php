<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInfosToEtablissementTable extends Migration
{
    public function up()
    {
        Schema::table('etablissements', function (Blueprint $table) {
            $table->string('doyen');
            $table->string('doyen_profile'); // par exemple, URL d'image
            $table->text('mot_doyen');
            $table->text('mission');
            $table->string('telephoneFixe1');
            $table->string('telephoneFixe2')->nullable(); // seul champ non obligatoire
            $table->string('instagram_page');
            $table->string('X_page');
            $table->string('facebook_page');
            $table->integer('nbr_EtudiantsGradués');
        });
    }

    public function down()
    {
        Schema::table('etablissement', function (Blueprint $table) {
            $table->dropColumn([
                'doyen',
                'doyen_profile',
                'mot_doyen',
                'mission',
                'telephoneFixe1',
                'telephoneFixe2',
                'instagram_page',
                'X_page',
                'facebook_page',
                'nbr_EtudiantsGradués'
            ]);
        });
    }
}
