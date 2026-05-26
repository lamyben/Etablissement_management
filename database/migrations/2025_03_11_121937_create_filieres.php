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
        Schema::create('filieres', function (Blueprint $table) {
            $table->id();
            $table->string('nom',20);
            $table->text('description');
            $table->unsignedBigInteger('departement_id');
            $table->foreign('departement_id')
                ->references('id')
                ->on('departements');
            $table->unsignedBigInteger('responsable_id');
            $table->foreign('responsable_id')
                ->references('id')
                ->on('responsables');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filieres');
    }
};
