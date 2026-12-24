<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajouter les colonnes role et is_active à la table users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Définir le rôle de l'utilisateur (professeur, étudiant ou administrateur)
            $table->string('role')->default('professeur');

            // Indiquer si le compte utilisateur est actif
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Supprimer les colonnes role et is_active.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Supprimer les deux colonnes ajoutées
            $table->dropColumn(['role', 'is_active']);
        });
    }
};