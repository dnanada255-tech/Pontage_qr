<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Créer la table des groupes.
     */
    public function up(): void
    {
        Schema::create('groups', function (Blueprint $table) {

            // Identifiant unique du groupe
            $table->id();

            // Enregistrer le nom du groupe (exemple : GRS)
            $table->string('name');

            // Ajouter les dates de création et de modification
            $table->timestamps();
        });
    }

    /**
     * Supprimer la table des groupes.
     */
    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
