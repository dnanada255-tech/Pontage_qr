<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Créer la table des présences des étudiants.
     */
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {

            // Identifiant unique de la présence
            $table->id();

            // Identifiant de la séance concernée
            $table->foreignId('session_id')
                ->constrained('seances')
                ->cascadeOnDelete();

            // Identifiant de l'étudiant
            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Statut de présence de l'étudiant
            $table->enum('status', [
                'present',
                'absent'
            ])->default('present');

            // Date et heure d'enregistrement de la présence
            $table->timestamp('marked_at')->nullable();

            // Empêcher le double pointage pour une même séance
            $table->unique(['session_id', 'student_id']);

            // Dates de création et de modification
            $table->timestamps();
        });
    }

    /**
     * Supprimer la table des présences.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};