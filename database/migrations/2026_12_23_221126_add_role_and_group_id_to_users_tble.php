<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    /**
     * Ajouter une clé étrangère pour associer un utilisateur à un groupe.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Ajouter la colonne group_id pour identifier le groupe de l'étudiant
            $table->foreignId('group_id')
                ->nullable()
                ->constrained('groups')
                ->nullOnDelete();

        });
    }
    /**
     * Supprimer la relation entre les utilisateurs et les groupes.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Supprimer la clé étrangère associée au groupe
            $table->dropForeign(['group_id']);

            // Supprimer la colonne group_id
            $table->dropColumn('group_id');

        });
    }
};