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

        // création de la table des présences
        Schema::create('attendances', function (Blueprint $table) {
            
            //identifiant unique de la table des présences
            $table->id();

            //identifiant de la séance concernée
            $table->foreignID('session_id')
                  ->constrained('seances')
                  ->cascade0nDelete();

            // identifiant de l'étudiant
            $table->foreignID('student_id')
                  ->constrained('users')
                  ->cascade0nDelete();

            // statut de sprésences de l'étudiant
            $table->enum('status', [
                'present',
                'absent'
            ])->default('present');

            //date et heure d'enregistrement de la présence
            $table->timestamp('marked_at')->nullable();

            // empecher un étudiant de s'enregistrer plusieurs fois dans la même séance
            $table->unique(['session_id', 'student_id']);

            // date de création et de modification
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
