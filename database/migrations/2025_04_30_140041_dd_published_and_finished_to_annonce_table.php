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
        Schema::table('annonces', function (Blueprint $table) {
            $table->date('published')->nullable();
            $table->date('finished')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('annonce', function (Blueprint $table) {
            $table->dropColumn(['published', 'finished']);
        });
    }
    
};
