<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GroupModule extends Model
{

    protected $table = 'group_module';
    // L'affectation appartient à un groupe
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    // L'affectation appartient à un module
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    // L'affectation appartient à un professeur
    public function professeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    // Une affectation peut avoir plusieurs sessions
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }
}
