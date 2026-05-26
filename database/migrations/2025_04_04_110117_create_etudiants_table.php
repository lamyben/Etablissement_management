<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->string('cni', 20);
            $table->string('codeMassar', 10);
            $table->date('dateNaissance');
            $table->string('nomArab');
            $table->string('prenomArab');
            $table->string('villeNaissanceArb');
            $table->string('villeNaissanceFR');
            $table->text('adress');
            $table->string('paysFr');
            $table->string('paysArab');
            $table->boolean('handicap')->default(false);
            $table->enum('sexe', ['Homme', 'Femme']);
            $table->string('bac');
            $table->string('bac_2')->nullable();
            $table->string('bac_3')->nullable();
            $table->string('image_profile')->nullable();
            $table->unsignedBigInteger('niveau_id');
            $table->foreign('niveau_id')
                ->references('id')
                ->on('niveaux');
            $table->unsignedBigInteger('filiere_id');
            $table->foreign('filiere_id')
                ->references('id')
                ->on('filieres');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id')
                ->on('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};