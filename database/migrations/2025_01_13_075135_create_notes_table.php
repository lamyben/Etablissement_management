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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->double('note');
            $table->string('session');
            $table->unsignedBigInteger('filiere_id');
            $table->foreign('filiere_id')
                ->references('id')
                ->on('filieres');
            $table->unsignedBigInteger('etudiant_id');
            $table->foreign('etudiant_id')
                ->references('id')
                ->on('etudiants');
            $table->unsignedBigInteger('module_id');
            $table->foreign('module_id')
                ->references('id')
                ->on('modules');
            $table->unsignedBigInteger('element_id');
            $table->foreign('element_id')
                ->references('id')
                ->on('element_modules');

            $table->unsignedBigInteger('niveau_id');
            $table->foreign('niveau_id')
                ->references('id')
                ->on('niveaux');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
