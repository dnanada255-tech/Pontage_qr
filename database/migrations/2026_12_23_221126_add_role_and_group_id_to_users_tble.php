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
        Schema::table('users', function (Blueprint $table) {
            
            // définir le role de chaque utilisateur
            $table->enum('role', [
                'admin',
                'professor',
                'student'
            ])->default('student');

            // associer un étudiant à un groupe
            // les professers et admins n'ont pas de groupe obligatoire
            $table->foreignID('group_id')
                ->nullable()
                ->constrained('groups')
                ->null0nDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            
            //supprimer la clé étrangère
            $table->dropForeign(['group_id']);

            //supprimer les colonnes ajoutées
            $table->dropColumn(['role', 'group_id']);
        });
    }
};
