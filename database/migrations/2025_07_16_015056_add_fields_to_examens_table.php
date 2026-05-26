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
        Schema::table('examens', function (Blueprint $table) {
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->boolean('etat')->default(true); 
        });
    }

    public function down()
    {
        Schema::table('examens', function (Blueprint $table) {
            $table->dropColumn(['date_debut', 'date_fin', 'etat']);
        });
    }

};
