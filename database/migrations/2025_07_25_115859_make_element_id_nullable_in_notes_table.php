<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            // Rendre la colonne element_id nullable
            $table->unsignedBigInteger('element_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            // Revenir à NOT NULL (si nécessaire)
            $table->unsignedBigInteger('element_id')->nullable(false)->change();
        });
    }
};
