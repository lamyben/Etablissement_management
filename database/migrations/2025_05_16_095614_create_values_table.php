<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValuesTable extends Migration
{
    public function up()
    {
        Schema::create('values', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->foreignId('etablissement_id') ->references('id')
                ->on('etablissements');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('values');
    }
}
