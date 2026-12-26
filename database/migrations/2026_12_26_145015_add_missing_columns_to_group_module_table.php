<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('group_module', function (Blueprint $table) {

            $table->foreignId('group_id')
                ->constrained('groups')
                ->cascadeOnDelete();

            $table->foreignId('module_id')
                ->constrained('modules')
                ->cascadeOnDelete();

            $table->foreignId('professor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->unique(['group_id', 'module_id']);
        });
    }

    public function down(): void
    {
        Schema::table('group_module', function (Blueprint $table) {

            $table->dropUnique(['group_id', 'module_id']);

            $table->dropForeign(['group_id']);
            $table->dropForeign(['module_id']);
            $table->dropForeign(['professor_id']);

            $table->dropColumn([
                'group_id',
                'module_id',
                'professor_id'
            ]);
        });
    }
};