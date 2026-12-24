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

        // création de la table intermédiaire
        Schema::create('group_module', function (Blueprint $table) {
            
            // identifiant unique
            $table->id();

            //clé étrangère vers la table groups
            $table->foreignID('group_id')
                  ->constrained('groups')
                  ->cascade0nDelete();

            // clé étrangère vers la table modules
                $table->foreignID('module_id')
                      ->constrained('modules')
                      ->cascade0nDelete();
                      
            // identifiant du professeur résponsable du module
            $table->foreignID('professor_id')
                  ->constrained('users')
                  ->cascade0nDelete();
                  
            //un module ne peut étre associé qu'à un seul professeur
            //dans un même groupe, mais un professeur peut avoir plusieurs modules dans différents groupes
            $table->unique(['group_id', 'module_id']);
            
            // date de création et de modification
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_module');
    }
};
