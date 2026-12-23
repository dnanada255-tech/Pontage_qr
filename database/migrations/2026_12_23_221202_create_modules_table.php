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
        // dréation de la tabledes modules
        Schema::create('modules', function (Blueprint $table) {

            // identifiant unique du module
            $table->id();

            // Nom du module (ex: Administraion Réseaux)
            $table->string('name');

            //date de création et de modification
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
