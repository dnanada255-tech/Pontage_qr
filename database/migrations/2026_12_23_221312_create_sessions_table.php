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

        // création de la table des séances 
        Schema::create('seances', function (Blueprint $table) {

            // identifiant unique de la séance
            $table->id();

            // module, groupe et professeur concernés
            $table->foreignID('group_module_id')
                  ->constrained('group_module')
                  ->cascade0nDelete();
            
            // code unique utilisé pour identifier le qr code
            $table->string('qr_token')->unique();      
            
            // date et heure de début et de fin de la séance
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();

            // date de création et de modificationa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
