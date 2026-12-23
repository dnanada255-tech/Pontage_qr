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
        // création de la table des groupes
        Schema::create('groups', function (Blueprint $table) {

            // identifiant unique du groupe
            $table->id();

            // nom du grope ex: grs
            $table->string('name');

            // date de création et de modification
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
