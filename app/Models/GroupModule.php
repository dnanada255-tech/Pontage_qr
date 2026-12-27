<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GroupModule extends Model
{
    protected $table = 'group_module';

    // Relation avec le groupe
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    // Alias utilisé dans certaines parties du projet
    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    // Relation avec le module
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    // Relation avec le professeur
    public function professeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    // Une affectation peut avoir plusieurs séances
    public function sessions(): HasMany
    {
        return $this->hasMany(Seance::class, 'group_module_id');
    }
}
