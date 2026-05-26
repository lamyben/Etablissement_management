<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('professeurs', function (Blueprint $table) {
            $table->date('date_quit')->nullable()->after('DateFct'); // ou après un autre champ existant
            $table->boolean('retraite')->default(false)->after('date_quit');
        });
    }

    public function down()
    {
        Schema::table('professeurs', function (Blueprint $table) {
            $table->dropColumn('date_quit');
            $table->dropColumn('retraite');
        });
    }

};
