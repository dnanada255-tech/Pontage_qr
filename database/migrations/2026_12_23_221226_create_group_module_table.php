<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Créer la table intermédiaire entre les groupes,
     * les modules et les professeurs.
     */
    public function up(): void
    {
        Schema::create('group_module', function (Blueprint $table) {

            // Identifiant unique
            $table->id();

            // Clé étrangère vers la table groups
            $table->foreignId('group_id')
                ->constrained('groups')
                ->cascadeOnDelete();

            // Clé étrangère vers la table modules
            $table->foreignId('module_id')
                ->constrained('modules')
                ->cascadeOnDelete();

            // Identifiant du professeur responsable du module
            $table->foreignId('professor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Un seul professeur par module dans un même groupe
            $table->unique(['group_id', 'module_id']);

            // Dates de création et de modification
            $table->timestamps();
        });
    }

    /**
     * Supprimer la table intermédiaire.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_module');
    }
};