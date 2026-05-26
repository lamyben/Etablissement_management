<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNiveauIdToElementModulesTable extends Migration
{
    public function up()
    {
        Schema::table('element_modules', function (Blueprint $table) {
            $table->unsignedBigInteger('niveau_id')->nullable()->after('module_id');

            // Si tu veux une clé étrangère vers la table niveaux
            $table->foreign('niveau_id')->references('id')->on('niveaux')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('element_modules', function (Blueprint $table) {
            $table->dropForeign(['niveau_id']);
            $table->dropColumn('niveau_id');
        });
    }
}
