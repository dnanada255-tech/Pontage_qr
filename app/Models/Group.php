<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    // Un groupe peut avoir plusieurs associations avec les modules
    public function groupModules(): HasMany
    {
        return $this->hasMany(GroupModule::class);
    }
}