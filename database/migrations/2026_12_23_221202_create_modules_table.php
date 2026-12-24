<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Créer la table des affectations entre les groupes,
     * les modules et les professeurs.
     */
    public function up(): void
    {
        Schema::create('group_module', function (Blueprint $table) {

            // Identifiant unique de l'affectation
            $table->id();

            // Associer l'affectation à un groupe
            $table->foreignId('group_id')
                ->constrained('groups')
                ->cascadeOnDelete();

            // Associer l'affectation à un module
            $table->foreignId('module_id')
                ->constrained('modules')
                ->cascadeOnDelete();

            // Associer l'affectation à un professeur
            $table->foreignId('professor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Empêcher la répétition du même module dans un groupe
            $table->unique(['group_id', 'module_id']);

            // Ajouter les dates de création et de modification
            $table->timestamps();
        });
    }

    /**
     * Supprimer la table des affectations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_module');
    }
};
