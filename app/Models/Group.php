<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Group extends Model
{
    protected $fillable = [
        'name',
    ];

    // Un groupe contient plusieurs étudiants
    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'group_id')
                    ->where('role', 'student');
    }

    // Les associations entre groupes et modules
    public function groupModules(): HasMany
    {
        return $this->hasMany(GroupModule::class, 'group_id');
    }

    // Relation plusieurs-à-plusieurs avec les modules
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(
            Module::class,
            'group_module',
            'group_id',
            'module_id'
        )
        ->withPivot('professor_id')
        ->withTimestamps();
    }
}